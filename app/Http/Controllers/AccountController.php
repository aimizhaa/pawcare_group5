<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Support\NameFields;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;

class AccountController extends Controller
{
    public function register(Request $request)
    {
        if (is_string($request->input('email'))) $request->merge(['email'=>Str::lower(trim($request->input('email')))]);
        $data=$request->validate(NameFields::rules()+[
            'email'=>'required|email|max:191|unique:users,email',
            'password'=>'required|string|min:8|max:128|confirmed',
        ]);
        $user=User::create(NameFields::complete($data,'name')+['role'=>'customer','username'=>self::customerUsername()]);
        // The database retains an internal unique username for compatibility; customers never need it.
        return redirect()->route('login')->with('ok','Account created. Log in with your email address and your own password.')->withInput(['email'=>$user->email]);
    }

    private static function customerUsername(): string
    {
        do { $username='customer_'.Str::lower(Str::random(24)); }
        while (User::where('username',$username)->exists());
        return $username;
    }

    public static function googleConfigured(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'))
            && filled(config('services.google.redirect'));
    }

    public function googleStart(Request $request, string $intent)
    {
        if (!self::googleConfigured()) return back()->withErrors('Google sign-in has not been configured yet. Use your email and password for now.');
        if ($intent==='link') abort_unless($request->user()?->role==='customer',403);
        else abort_if(Auth::check(),403);
        $state=Str::random(64);
        $verifier=Str::random(80);
        $request->session()->put('google_oauth',[
            'state'=>$state,'verifier'=>$verifier,'intent'=>$intent,'issued'=>time(),
            'user_id'=>$intent==='link' ? Auth::id() : null,
        ]);
        $challenge=rtrim(strtr(base64_encode(hash('sha256',$verifier,true)),'+/','-_'),'=');
        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id'=>config('services.google.client_id'),
            'redirect_uri'=>config('services.google.redirect'),
            'response_type'=>'code','scope'=>'openid email profile','state'=>$state,
            'code_challenge'=>$challenge,'code_challenge_method'=>'S256','prompt'=>'select_account','access_type'=>'online',
        ],'', '&', PHP_QUERY_RFC3986));
    }

    public function googleCallback(Request $request)
    {
        $flow=$request->session()->pull('google_oauth');
        $received=$request->query('state');
        if (!is_array($flow) || !is_string($received) || !hash_equals($flow['state'] ?? '',$received)
            || time()-(int)($flow['issued'] ?? 0)>600) {
            return redirect()->route('login')->withErrors('Google sign-in expired or could not be verified. Start again.');
        }
        $intent=$flow['intent'];
        $returnUrl=$intent==='link' ? url('/dashboard') : ($intent==='register' ? route('register') : route('login'));
        if (!self::googleConfigured() || ($intent==='link' && (int)Auth::id()!==(int)$flow['user_id']) || ($intent!=='link' && Auth::check())) {
            return redirect($returnUrl)->withErrors('Google sign-in was not authorized for this session.');
        }
        $code=$request->query('code');
        if (!is_string($code) || $code==='' || $request->filled('error')) {
            return redirect($returnUrl)->withErrors('Google sign-in was cancelled. No account was changed.');
        }
        try {
            // Server-to-server exchange: the authorization code is bound to our client, redirect URI and PKCE verifier.
            // Never accept user IDs or emails supplied by the browser and never store access tokens.
            $tokens=Http::asForm()->acceptJson()->timeout(15)->post('https://oauth2.googleapis.com/token',[
                'client_id'=>config('services.google.client_id'), 'client_secret'=>config('services.google.client_secret'),
                'redirect_uri'=>config('services.google.redirect'),'grant_type'=>'authorization_code','code'=>$code,
                'code_verifier'=>$flow['verifier'],
            ]);
            if (!$tokens->successful() || !is_string($tokens->json('access_token'))) return redirect($returnUrl)->withErrors('Google could not complete authentication. Check the Google configuration.');
            $profile=Http::withToken($tokens->json('access_token'))->acceptJson()->timeout(15)->get('https://openidconnect.googleapis.com/v1/userinfo');
            $sub=$profile->json('sub');
            $rawEmail=$profile->json('email');
            if (!$profile->successful() || !is_string($sub) || $sub==='' || strlen($sub)>191
                || !is_string($rawEmail) || !filter_var($rawEmail,FILTER_VALIDATE_EMAIL) || strlen($rawEmail)>191
                || $profile->json('email_verified')!==true) {
                return redirect($returnUrl)->withErrors('Google did not provide a verified account email.');
            }
            $email=Str::lower($rawEmail);
            $existing=User::where('google_subject',$sub)->first();

            if ($intent==='link') {
                $user=$request->user();
                if (!$user || $user->role!=='customer') return redirect($returnUrl)->withErrors('This option is for customer accounts only.');
                if (($existing && $existing->id!==$user->id) || ($user->google_subject && $user->google_subject!==$sub)
                    || User::where('email',$email)->whereKeyNot($user->id)->exists()
                    || ($user->email && Str::lower($user->email)!==$email)) {
                    return redirect($returnUrl)->withErrors('Choose the Google account matching your PAWCARE email. That account may already be linked.');
                }
                $user->update(['google_subject'=>$sub,'email'=>$email]);
                return redirect($returnUrl)->with('ok','Google account connected. Next time you can sign in with Google.');
            }

            if ($existing) {
                if ($existing->role!=='customer') return redirect($returnUrl)->withErrors('Staff and admin must use their assigned username and password.');
                Auth::login($existing);
                $request->session()->regenerate();
                return redirect()->intended('/dashboard');
            }
            if (User::where('email',$email)->exists()) {
                return redirect()->route('login')->withErrors('An account already uses this email. Log in with your email and password first, then connect Google in your dashboard.');
            }
            if ($intent!=='register') {
                return redirect()->route('register')->withErrors('Register first using your Google account or create an account with your email and password.');
            }

            $first=trim((string)$profile->json('given_name', $profile->json('name','Google customer')));
            $last=trim((string)$profile->json('family_name',''));
            if ($first==='') $first='Google customer';
            if (mb_strlen(trim($first.' '.$last))>100) { $first=mb_substr(trim($first.' '.$last),0,100); $last=''; }
            // Unique, non-privileged customer username. No Google token is stored.
            $username=self::customerUsername();
            $user=User::create(NameFields::complete([
                'first_name'=>$first,'last_name'=>$last,'username'=>$username,'email'=>$email,
                'password'=>Str::random(64),'role'=>'customer','google_subject'=>$sub,
            ],'name'));
            Auth::login($user);
            $request->session()->regenerate();
            return redirect('/dashboard')->with('ok','Your Google customer account has been created.');
        } catch (QueryException $error) {
            // Uniqueness constraints also protect against concurrent account-linking requests.
            return redirect($returnUrl)->withErrors('Unable to connect this Google account. It may already be registered.');
        } catch (\Illuminate\Http\Client\ConnectionException $error) {
            return redirect($returnUrl)->withErrors('Unable to reach Google. Please try again later.');
        }
    }
}

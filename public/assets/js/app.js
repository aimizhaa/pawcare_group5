// Interface helpers only. All records, authentication and form submissions use Laravel.
document.querySelectorAll('[data-password]').forEach(button => {
  button.addEventListener('click', () => {
    const field = document.getElementById(button.dataset.password);
    const show = field.type === 'password';
    field.type = show ? 'text' : 'password';
    button.textContent = show ? 'Hide' : 'Show';
  });
});
const sidebar = document.getElementById('sb');
const sidebarButton = document.querySelector('[data-sidebar]');
if (sidebarButton && sidebar) {
  function toggleSidebar(open) {
    sidebar.classList.toggle('open',open);
    sidebarButton.setAttribute('aria-expanded',String(open));
  }
  sidebarButton.addEventListener('click', () => toggleSidebar(!sidebar.classList.contains('open')));
  document.addEventListener('click', e => {
    if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && !sidebarButton.contains(e.target)) toggleSidebar(false);
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') toggleSidebar(false); });
}
document.querySelectorAll('[data-print]').forEach(button => button.addEventListener('click', () => window.print()));
document.querySelectorAll('[data-table-search]').forEach(input => {
  const root = document.getElementById(input.dataset.tableSearch);
  if (!root) return;
  input.addEventListener('input', () => {
    const query = input.value.toLowerCase().trim();
    root.querySelectorAll('tbody tr').forEach(row => { row.hidden = !row.textContent.toLowerCase().includes(query); });
  });
});

// Mirror the official-document full name, while the server recomputes and validates it.
const firstName=document.getElementById('first_name'), lastName=document.getElementById('last_name'), fullName=document.getElementById('full_name_display');
if(firstName && lastName && fullName){
  function updateFullName(){fullName.value=[firstName.value.trim(),lastName.value.trim()].filter(Boolean).join(' ');}
  firstName.addEventListener('input',updateFullName);lastName.addEventListener('input',updateFullName);updateFullName();
}

(function(){
  function applyTheme(theme) {
    if (theme === 'dark') {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
    var btns = document.querySelectorAll('#theme-toggle');
    btns.forEach(function(b){
      try {
        b.textContent = theme === 'dark' ? 'Светлая тема' : 'Тёмная тема';
      } catch(e) {}
    });
  }

  var saved = null;
  try { saved = localStorage.getItem('site_theme'); } catch(e){}
  var defaultTheme = (saved === 'dark' || saved === 'light') ? saved : 'light';

  function toggleHandler(e) {
    var cur = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
    var next = cur === 'dark' ? 'light' : 'dark';
    applyTheme(next);
    try { localStorage.setItem('site_theme', next); } catch(e){}
  }

  document.addEventListener('DOMContentLoaded', function(){
    // сохр тем
    applyTheme(defaultTheme);

    var btns = document.querySelectorAll('#theme-toggle');
    btns.forEach(function(b){
      b.removeEventListener('click', toggleHandler);
      b.addEventListener('click', toggleHandler);
    });
  });

})();
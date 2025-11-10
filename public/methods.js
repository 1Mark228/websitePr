(function(){
    document.addEventListener('DOMContentLoaded', function(){
      var buttons = document.querySelectorAll('.btn-show-solution');
      // Загрузим сохранённое состояние (idx → true/false)
      var saved = localStorage.getItem('solutionsVisible');
      var state = saved ? JSON.parse(saved) : {};
  
      buttons.forEach(function(btn, idx){
        var sol = btn.parentElement.querySelector('.solution');
  
        // Восстановим: если в state[idx] == true → показываем решение
        if (state[idx]) {
          sol.classList.remove('hidden');
          btn.textContent = 'Скрыть решение';
        }
  
        btn.addEventListener('click', function(){
          // Текущий флаг до клика
          var isVisible = !sol.classList.contains('hidden');
  
          // Переключаем
          sol.classList.toggle('hidden');
          var nowVisible = !sol.classList.contains('hidden');
          btn.textContent = nowVisible ? 'Скрыть решение' : 'Показать решение';
  
          // Обновляем state и сохраняем
          state[idx] = nowVisible;
          localStorage.setItem('solutionsVisible', JSON.stringify(state));
        });
      });
    });
  })();
  
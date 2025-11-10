// profile.js (ES5)
(function(){
    document.addEventListener('DOMContentLoaded', function(){
      var errorListEl  = document.getElementById('error-list');
      var clearBtn     = document.getElementById('clear-errors');
      var progressBar  = document.getElementById('profile-progress');
      var progressText = document.getElementById('progress-text');
  
      var taskNames = {
        task1: '1. Прямоугольник 5×3',
        task2: '2. Квадрат 4×4',
        task3: '3. Пятиугольник (540°)',
        task4: '4. Треугольник 6×4',
        task5: '5. Шестиугольник периметр',
        task6: '6. Семиугольник (900°)'
      };
  
      function render() {
        // Ошибки
        var errors    = JSON.parse(localStorage.getItem('errors') || '[]');
        // Успехи
        var successes = JSON.parse(localStorage.getItem('successes') || '[]');
  
        // Прогресс
        var total   = Object.keys(taskNames).length;
        var done    = successes.length;
        progressBar.max   = total;
        progressBar.value = done;
        progressText.textContent = ' ' + done + ' из ' + total;
  
        // Список ошибок
        errorListEl.innerHTML = '';
        if (errors.length === 0) {
          var li0 = document.createElement('li');
          li0.textContent = 'Ошибок нет — молодец!';
          li0.style.fontStyle = 'italic';
          errorListEl.appendChild(li0);
        } else {
          var counts = {};
          errors.forEach(function(id){
            counts[id] = (counts[id] || 0) + 1;
          });
          for (var id in counts) {
            if (counts.hasOwnProperty(id)) {
              var li = document.createElement('li');
              li.textContent = taskNames[id] + ': ошибок ' + counts[id] + ' раз';
              errorListEl.appendChild(li);
            }
          }
        }
      }
  
      clearBtn.addEventListener('click', function() {
        localStorage.removeItem('errors');
        localStorage.removeItem('successes');
        render();
      });
  
      render();
    });
  })();
  
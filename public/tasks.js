document.addEventListener('DOMContentLoaded', function() {
  var buttons = document.querySelectorAll('.btn-check');
  Array.prototype.forEach.call(buttons, function(btn) {
    btn.addEventListener('click', function() {
      var taskId = btn.getAttribute('data-task');
      var idx = taskId.slice(4);
      var input = document.getElementById('answer' + idx);
      var feedback = document.getElementById('fb' + idx);
      var value = input ? input.value : '';

      if (value === '' || value === null) {
        feedback.textContent = 'Введите ответ';
        feedback.style.color = 'red';
        return;
      }

      fetch('/api/tasks.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ task: taskId, answer: value })
      })
      .then(function(res) { return res.json().then(function(json){ return {ok: res.ok, json: json}; }); })
      .then(function(resp) {
        if (!resp.ok) {
          feedback.textContent = 'Ошибка: ' + (resp.json.error || 'server error');
          feedback.style.color = 'red';
          return;
        }
        if (resp.json.correct) {
          feedback.textContent = '✅ Верно!';
          feedback.style.color = 'green';
          try {
            var succ = JSON.parse(localStorage.getItem('successes') || '[]');
            if (succ.indexOf(taskId) === -1) { succ.push(taskId); localStorage.setItem('successes', JSON.stringify(succ)); }
          } catch(e) {}
        } else {
          feedback.textContent = '❌ Неверно, попробуй ещё.';
          feedback.style.color = 'red';
          try {
            var errs = JSON.parse(localStorage.getItem('errors') || '[]');
            errs.push(taskId);
            localStorage.setItem('errors', JSON.stringify(errs));
          } catch(e) {}
        }
      })
      .catch(function(err) {
        feedback.textContent = 'Сеть/сервер: ' + err.message;
        feedback.style.color = 'red';
      });
    });
  });
});
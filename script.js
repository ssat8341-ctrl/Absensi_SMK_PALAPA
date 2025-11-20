// Prevent double submit
document.addEventListener('DOMContentLoaded', function () {
  var forms = document.querySelectorAll('form')
  forms.forEach(function (f) {
    f.addEventListener('submit', function () {
      var btn = f.querySelector('button[type="submit"]')
      if (btn) {
        btn.disabled = true
        btn.textContent = 'Mengirim...'
      }
    })
  })
})

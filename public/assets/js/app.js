// Ask for confirmation before destructive actions.
document.querySelectorAll('button.danger').forEach(function (b) {
  b.addEventListener('click', function (ev) {
    if (!confirm('Confirmer cette action ?')) ev.preventDefault();
  });
});

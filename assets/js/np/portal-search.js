(function() {
  function init() {
    var gradeSelect = document.getElementById("np-search-grade");
    if (gradeSelect) {
      gradeSelect.addEventListener("change", function() {
        if (this.value) {
          window.location.href = "Modules.php?modname=Students/Student.php&grade_id=" + encodeURIComponent(this.value);
        }
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

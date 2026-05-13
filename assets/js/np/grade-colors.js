(function() {
  function init() {
    document.querySelectorAll(".np-grades-table td").forEach(function(td) {
      var text = td.textContent.trim().replace(",", ".");
      var val = parseFloat(text);
      if (!isNaN(val) && text !== "") {
        if (val >= 90)      td.className = "np-grade-excellent";
        else if (val >= 80) td.className = "np-grade-good";
        else if (val >= 70) td.className = "np-grade-average";
        else if (val >= 0)  td.className = "np-grade-low";
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

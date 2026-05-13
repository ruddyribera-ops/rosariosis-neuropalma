(function() {
  function init() {
    var courseColors = {
      "MATEM": "#4A8A5E",
      "MATH": "#4A8A5E",
      "ESPA": "#5B7A9B",
      "LENG": "#5B7A9B",
      "LANGUAGE": "#5B7A9B",
      "CIENC": "#8B5B5B",
      "SCIENCE": "#8B5B5B",
      "NATUR": "#8B5B5B",
      "SOCIAL": "#9B7A5B",
      "HISTOR": "#9B7A5B",
      "INGL": "#7A5B9B",
      "ENGLISH": "#7A5B9B",
      "FÍSICA": "#5B9B6F",
      "FISICA": "#5B9B6F",
      "SPORT": "#5B9B6F",
      "ARTE": "#9B5B8A",
      "ART": "#9B5B8A",
      "MUS": "#9B5B8A"
    };
    document.querySelectorAll(".schedule-grid td:not(:first-child)").forEach(function(cell) {
      var text = cell.textContent.toUpperCase();
      for (var key in courseColors) {
        if (text.indexOf(key) !== -1) {
          cell.style.borderLeftColor = courseColors[key];
          cell.style.borderLeftWidth = "4px";
          cell.style.borderLeftStyle = "solid";
          break;
        }
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

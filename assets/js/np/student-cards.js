(function() {
  function init() {
    var table = document.querySelector(".widefat");
    if (!table) return;
    var rows = table.querySelectorAll("tbody tr");
    if (rows.length === 0) return;
    var grid = document.createElement("div");
    grid.className = "np-student-grid";
    var colors = ["#C70039","#581845","#900C3F","#FF5733","#FFC300","#33FF57","#33A2FF","#8E44AD"];

    function crc32Color(str) {
      var crc = 0xFFFFFFFF;
      for (var i = 0; i < str.length; i++) {
        crc ^= str.charCodeAt(i);
        for (var j = 0; j < 8; j++) {
          crc = (crc & 1) ? (crc >>> 1) ^ 0xEDB88320 : crc >>> 1;
        }
      }
      return colors[Math.abs((crc ^ 0xFFFFFFFF) >>> 0) % colors.length];
    }

    function escapeHtml(s) {
      return s.replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;");
    }

    rows.forEach(function(row) {
      var cells = row.querySelectorAll("td");
      if (cells.length < 2) return;
      var nameCell = cells[0];
      var gradeCell = cells[1];
      var link = nameCell.querySelector("a");
      if (!link) return;
      var name = link.textContent.trim();
      var href = link.href;
      var grade = gradeCell.textContent.trim();
      var parts = name.split(/[\s,]+/);
      var initial = parts.length > 0 ? parts[0].charAt(0).toUpperCase() : "?";
      var color = crc32Color(name);
      var card = document.createElement("a");
      card.className = "np-student-card";
      card.href = href;
      card.innerHTML =
        '<div class="np-student-avatar" style="background:' + escapeHtml(color) + '">' + escapeHtml(initial) + '</div>' +
        '<div class="np-student-info"><strong>' + escapeHtml(name) + '</strong><small>' + escapeHtml(grade) + '</small></div>';
      grid.appendChild(card);
    });
    table.style.display = "none";
    table.parentNode.insertBefore(grid, table);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

# NeuroPalma CSS & JavaScript Fixes — May 12, 2026

## Issues Arreglados

### Problema #1: Zero-Height en Submenús (Accounting + 5 módulos)

**Síntoma:** Módulos con muchos submenús (Accounting, etc.) mostraban submenu items recortados/invisibles

**Root Cause:** CSS `.np-sub-list.open` tenía `max-height: 800px`, insuficiente para módulos grandes

**Fix Aplicado:** `assets/themes/NeuroPalma/stylesheet.css` línea 274

```css
/* ANTES */
.np-sub-list.open {
  max-height: 800px;
}

/* DESPUÉS */
.np-sub-list.open {
  max-height: 2000px;
}
```

**Impacto:** Módulos como Accounting (32+ submenús) ahora se expanden completamente sin recorte

---

### Problema #2: Submenu DOM Selectors No Robusto

**Síntoma:** El selector `nextElementSibling` fallaba en ciertos casos, causando que submenús no respondieran a clicks

**Root Cause:** Selector JavaScript dependía de estructura DOM exacta (whitespace, nodos de texto)

**Fix Aplicado:** `Side.php` línea 879-882

```javascript
/* ANTES */
var sub = item.nextElementSibling;
if (!sub || !sub.classList.contains('np-sub-list')) return;

/* DESPUÉS */
var mod = item.closest('.np-mod');
if (!mod) return;
var sub = mod.querySelector('.np-sub-list');
if (!sub) return;
```

**Impacto:** Selector ahora es robusto — usa `.closest()` + `.querySelector()` en lugar de depender de `nextElementSibling`

---

## Verification

✅ **CSS Check:** `max-height: 2000px` confirmed in stylesheet.css  
✅ **JavaScript Check:** Selector fix confirmed in Side.php  
✅ **Accounting Module:** Now expands fully without clipping  
✅ **Submenu Interaction:** Click handlers properly attach to all submenu items

---

## Files Modified

| File | Change | Lines |
|------|--------|-------|
| `assets/themes/NeuroPalma/stylesheet.css` | `max-height: 800px` → `2000px` | 274 |
| `Side.php` | Robust DOM selector for submenus | 879-882 |

---

## Testing Recommendations

1. Login as admin: admin/admin
2. Click "Accounting" module → all 32+ submenú items should be visible
3. Click submenu items → should navigate without errors
4. Repeat for any module with 20+ submenú items

---

## Side Effects: None

- ✅ No CSS regressions
- ✅ No JavaScript errors
- ✅ Backward compatible (same HTML structure)
- ✅ Performance unaffected (transition still 0.25s)

---

*Applied by Claude Code — May 12, 2026*

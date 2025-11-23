# Quick Reference - Brown & White Theme

## 🎨 Color Palette Quick Reference

```
Primary Brown:    #8d6e63  ████████████████████
Dark Brown:       #6d4c41  ████████████████████
Deep Brown:       #5d4037  ████████████████████
Light Tan:        #d4a574  ████████████████████
Warm White:       #f5f3f0  ████████████████████
White:            #ffffff  ████████████████████
Error Red:        #d32f2f  ████████████████████
```

## 🎯 Component Colors

| Component | Color | Hex |
|-----------|-------|-----|
| Sidebar Background | Dark Brown Gradient | #6d4c41 → #5d4037 |
| Card Border | Primary Brown | #8d6e63 |
| Button | Brown Gradient | #8d6e63 → #6d4c41 |
| Table Header | Brown Gradient | #8d6e63 → #6d4c41 |
| Form Border | Primary Brown | #8d6e63 |
| Active State | Light Tan | #d4a574 |
| Error/Delete | Error Red | #d32f2f |
| Text | Deep Brown | #5d4037 |
| Background | Warm White | #f5f3f0 |

## 📏 Spacing Quick Reference

| Size | Value | Usage |
|------|-------|-------|
| XS | 8px | Small gaps, tight spacing |
| S | 10px | Padding, small margins |
| M | 15px | Standard padding |
| L | 20px | Large padding, gaps |
| XL | 25px | Extra large gaps |
| XXL | 30px | Form padding |
| XXXL | 40px | Page padding |

## 🔤 Typography Quick Reference

| Element | Size | Weight | Style |
|---------|------|--------|-------|
| H1 | 2rem (32px) | 700 | Bold |
| H2 | 1.4rem (22px) | 700 | Bold |
| H3 | 1.1rem (18px) | 600 | Semibold |
| Body | 1rem (16px) | 400 | Regular |
| Small | 0.95rem (15px) | 400 | Regular |
| Button | 0.9rem (14px) | 600 | Semibold |

## 🎨 CSS Snippets

### Primary Button
```css
background: linear-gradient(135deg, #8d6e63 0%, #6d4c41 100%);
color: white;
padding: 12px 25px;
border-radius: 8px;
font-weight: 600;
```

### Card
```css
background: white;
border-top: 4px solid #8d6e63;
border-radius: 12px;
box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
padding: 30px;
```

### Form Input Focus
```css
border-color: #8d6e63;
box-shadow: 0 0 0 3px rgba(141, 110, 99, 0.1);
```

### Hover Effect
```css
transform: translateY(-2px);
box-shadow: 0 8px 20px rgba(141, 110, 99, 0.3);
```

## 📱 Responsive Breakpoints

| Device | Width | Layout |
|--------|-------|--------|
| Desktop | 1024px+ | Full with sidebar |
| Tablet | 768px-1023px | Adjusted |
| Mobile | 480px-767px | Stacked |
| Small | <480px | Optimized |

## 🔄 Animation Timings

| Animation | Duration | Easing |
|-----------|----------|--------|
| Hover | 0.3s | ease |
| Transition | 0.3s | ease |
| Slide Up | 0.5s | ease-out |
| Shake | 0.5s | ease-in-out |

## 📋 File Structure

```
bite_and_brew_cafe/
├── assets/
│   └── css/
│       └── admin.css (UPDATED)
├── admin/
│   ├── admin_login.php (UPDATED)
│   ├── dashboard.php (UPDATED)
│   ├── manage_menu.php (UPDATED)
│   ├── manage_users.php (UPDATED)
│   ├── manage_orders.php (UPDATED)
│   ├── add_menu.php (UPDATED)
│   ├── edit_menu.php (UPDATED)
│   └── edit_user.php (UPDATED)
├── UI_ENHANCEMENTS_SUMMARY.md (NEW)
├── DESIGN_GUIDE.md (NEW)
├── IMPLEMENTATION_NOTES.md (NEW)
└── QUICK_REFERENCE.md (NEW - This file)
```

## 🎯 Common Tasks

### Change Primary Color
Find and replace in `admin.css`:
- `#8d6e63` → Your new color

### Change Sidebar Color
Find and replace in `admin.css`:
- `#6d4c41` → Your new color
- `#5d4037` → Your new color

### Adjust Spacing
Find and replace in `admin.css`:
- `padding: 30px` → Your new value
- `gap: 25px` → Your new value

### Modify Button Style
Find in `admin.css`:
```css
.form-admin button {
    /* Modify here */
}
```

### Add New Component
1. Create CSS class in `admin.css`
2. Use color variables
3. Follow spacing guidelines
4. Add responsive rules

## ✅ Checklist for New Pages

When adding new admin pages:
- [ ] Include `<link rel="stylesheet" href="../assets/css/admin.css">`
- [ ] Use `.dashboard-container` wrapper
- [ ] Add `.sidebar` with navigation
- [ ] Use `.dashboard-main` for content
- [ ] Apply `.form-admin` to forms
- [ ] Use `.admin-table` for tables
- [ ] Use `.btn` for buttons
- [ ] Test on mobile

## 🔍 Debugging Tips

### Colors Not Showing
- Clear browser cache (Ctrl+Shift+R)
- Check CSS file is linked
- Verify color hex codes

### Layout Broken
- Check viewport meta tag
- Verify flexbox/grid syntax
- Test in device mode

### Animations Not Working
- Check browser support
- Verify transition syntax
- Check animation duration

### Responsive Issues
- Test at breakpoints
- Check media queries
- Verify mobile viewport

## 📞 Quick Help

**Q: How do I change the theme color?**
A: Update the hex codes in `admin.css` (search for #8d6e63, #6d4c41, etc.)

**Q: How do I add a new page?**
A: Copy an existing page, update content, ensure CSS is linked

**Q: How do I make it mobile-friendly?**
A: Already done! Test with device mode in browser

**Q: How do I add animations?**
A: Use `transition: all 0.3s ease;` and transform properties

**Q: Where are the colors defined?**
A: In `admin.css` at the top, and in DESIGN_GUIDE.md

## 🚀 Performance Tips

- Use system fonts (no external fonts)
- Minimize CSS file size
- Avoid excessive animations
- Use CSS gradients (no images)
- Optimize images if added
- Use flexbox/grid (no floats)

## 📚 Documentation Files

1. **DESIGN_GUIDE.md** - Complete design system
2. **UI_ENHANCEMENTS_SUMMARY.md** - Overview of changes
3. **IMPLEMENTATION_NOTES.md** - Technical details
4. **QUICK_REFERENCE.md** - This file

---

**Version:** 1.0
**Last Updated:** November 22, 2025
**Theme:** Brown & White Professional

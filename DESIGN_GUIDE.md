# Bite & Brew Cafe - Design Guide

## 🎨 Color Palette

### Primary Colors
| Color | Hex Code | Usage |
|-------|----------|-------|
| Primary Brown | #8d6e63 | Buttons, Links, Accents |
| Dark Brown | #6d4c41 | Sidebar, Headers, Hover States |
| Deep Brown | #5d4037 | Text, Headings |
| Warm White | #f5f3f0 | Background |
| White | #ffffff | Cards, Forms |

### Accent Colors
| Color | Hex Code | Usage |
|-------|----------|-------|
| Light Tan | #d4a574 | Active States, Highlights |
| Error Red | #d32f2f | Delete Buttons, Errors |
| Success Green | #4caf50 | Success Messages (if needed) |

## 📐 Typography

### Font Family
```css
font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
```

### Font Sizes
- **H1 (Page Titles):** 2rem (32px)
- **H2 (Section Titles):** 1.4rem (22px)
- **H3 (Card Titles):** 1.1rem (18px)
- **Body Text:** 1rem (16px)
- **Small Text:** 0.95rem (15px)
- **Button Text:** 0.9rem (14px)

### Font Weights
- **Regular:** 400
- **Medium:** 500
- **Semibold:** 600
- **Bold:** 700

## 🎯 Component Styles

### Buttons
```css
/* Primary Button */
background: linear-gradient(135deg, #8d6e63 0%, #6d4c41 100%);
color: white;
padding: 12px 25px;
border-radius: 8px;
font-weight: 600;
text-transform: uppercase;
letter-spacing: 0.5px;
transition: all 0.3s ease;

/* Hover State */
transform: translateY(-2px);
box-shadow: 0 8px 20px rgba(141, 110, 99, 0.3);
```

### Cards
```css
background: white;
padding: 30px;
border-radius: 12px;
border-top: 4px solid #8d6e63;
box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
transition: all 0.3s ease;

/* Hover State */
transform: translateY(-8px);
box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
```

### Forms
```css
background: white;
padding: 30px;
border-radius: 12px;
border-left: 5px solid #8d6e63;
box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);

/* Input Focus */
border-color: #8d6e63;
box-shadow: 0 0 0 3px rgba(141, 110, 99, 0.1);
```

### Tables
```css
/* Header */
background: linear-gradient(135deg, #8d6e63 0%, #6d4c41 100%);
color: white;

/* Row Hover */
background: #faf8f6;
box-shadow: inset 0 0 10px rgba(141, 110, 99, 0.05);
```

## 📏 Spacing System

### Padding
- **Small:** 10px
- **Medium:** 15px
- **Large:** 20px
- **XLarge:** 30px
- **XXLarge:** 40px

### Margins
- **Small:** 10px
- **Medium:** 15px
- **Large:** 20px
- **XLarge:** 25px
- **XXLarge:** 35px

### Gaps (Flexbox)
- **Small:** 8px
- **Medium:** 15px
- **Large:** 20px
- **XLarge:** 25px

## 🔄 Animations

### Transitions
```css
transition: all 0.3s ease;
```

### Common Effects
- **Hover Lift:** `transform: translateY(-2px);`
- **Hover Scale:** `transform: scale(1.05);`
- **Hover Slide:** `transform: translateX(5px);`
- **Slide Up:** `animation: slideUp 0.5s ease-out;`

## 📱 Responsive Design

### Breakpoints
- **Desktop:** 1024px+
- **Tablet:** 768px - 1023px
- **Mobile:** 480px - 767px
- **Small Mobile:** < 480px

### Mobile Adjustments
```css
@media (max-width: 768px) {
    /* Stack layout vertically */
    /* Reduce padding */
    /* Adjust font sizes */
    /* Hide non-essential elements */
}
```

## 🎨 Sidebar Navigation

### Styling
```css
width: 260px;
background: linear-gradient(135deg, #6d4c41 0%, #5d4037 100%);
color: white;
padding: 30px 0;
box-shadow: 4px 0 15px rgba(0, 0, 0, 0.15);
```

### Navigation Links
```css
/* Normal State */
color: rgba(255, 255, 255, 0.85);
padding: 12px 20px;
border-radius: 8px;
transition: all 0.3s ease;

/* Hover State */
background: rgba(255, 255, 255, 0.15);
transform: translateX(5px);

/* Active State */
background: rgba(255, 255, 255, 0.25);
border-left: 4px solid #d4a574;
```

## 🌐 Dashboard Layout

### Container
```css
display: flex;
min-height: 100vh;
background: #faf8f6;
```

### Main Content
```css
flex: 1;
padding: 40px;
overflow-y: auto;
```

## 📊 Stats Cards Grid

```css
display: grid;
grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
gap: 25px;
```

## 🔐 Login Page

### Background
```css
background: linear-gradient(135deg, #8d6e63 0%, #6d4c41 100%);
```

### Container
```css
background: white;
padding: 50px;
border-radius: 15px;
box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
max-width: 420px;
```

## 🎯 Best Practices

### Color Usage
- Use primary brown for main actions
- Use dark brown for hover states
- Use red only for destructive actions
- Keep white backgrounds for readability

### Typography
- Use uppercase for buttons and labels
- Use proper hierarchy for headings
- Maintain consistent font sizes
- Use letter-spacing for elegance

### Spacing
- Maintain consistent padding/margins
- Use gaps for flexbox layouts
- Avoid cramped designs
- Ensure mobile-friendly spacing

### Animations
- Keep animations smooth (0.3s)
- Use ease timing functions
- Avoid excessive animations
- Ensure animations enhance UX

### Accessibility
- Maintain sufficient color contrast
- Use semantic HTML
- Include proper labels
- Support keyboard navigation

## 📋 Component Checklist

- [x] Sidebar Navigation
- [x] Dashboard Cards
- [x] Forms
- [x] Tables
- [x] Buttons
- [x] Login Page
- [x] Responsive Design
- [x] Animations
- [x] Color Scheme
- [x] Typography

## 🚀 Implementation Tips

1. **Consistency:** Always use the defined colors and spacing
2. **Responsiveness:** Test on multiple devices
3. **Performance:** Minimize CSS file size
4. **Accessibility:** Ensure proper contrast ratios
5. **Maintenance:** Keep design guide updated

---

**Design System Version:** 1.0
**Last Updated:** November 22, 2025
**Theme:** Brown & White Professional

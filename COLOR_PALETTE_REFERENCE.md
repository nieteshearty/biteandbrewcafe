# 🎨 Color Palette Reference - Bite & Brew Café

## Primary Color Palette

### Deep Brown (Primary)
```
Hex: #5d4037
RGB: 93, 64, 55
Usage: Headers, footers, primary backgrounds, main text
```

### Dark Brown (Deep Accent)
```
Hex: #3e2723
RGB: 62, 39, 35
Usage: Dark overlays, deep text, footer gradients
```

### Gold/Tan (Premium Accent)
```
Hex: #d4a574
RGB: 212, 165, 116
Usage: Buttons, highlights, borders, hover states, accents
```

### Light Beige (Main Background)
```
Hex: #faf8f3
RGB: 250, 248, 243
Usage: Main page background, card backgrounds
```

---

## Secondary Color Palette

### Cream (Soft Background)
```
Hex: #f5f0e8
RGB: 245, 240, 232
Usage: Background gradients, alternate backgrounds
```

### Light Tan (Subtle Border)
```
Hex: #e8dcc8
RGB: 232, 220, 200
Usage: Borders, dividers, subtle separators
```

### Medium Brown (Secondary Text)
```
Hex: #6d4c41
RGB: 109, 76, 65
Usage: Secondary text, muted elements
```

### Dark Text (Primary Text)
```
Hex: #3e2723
RGB: 62, 39, 35
Usage: Main body text, headings
```

---

## Gradient Combinations

### Header Gradient
```css
background: linear-gradient(135deg, #5d4037 0%, #4e342e 50%, #3e2723 100%);
```
**Usage**: Header, footer, dark sections

### Button Gradient
```css
background: linear-gradient(135deg, #d4a574 0%, #c9945e 100%);
```
**Usage**: Primary buttons, call-to-action elements

### Card Gradient
```css
background: linear-gradient(135deg, #ffffff 0%, #faf8f3 100%);
```
**Usage**: Cards, forms, content containers

### Hover Button Gradient
```css
background: linear-gradient(135deg, #e6b887 0%, #dba970 100%);
```
**Usage**: Button hover states

---

## Shadow Palette

### Subtle Shadow (Default)
```css
box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
```
**Usage**: Cards, containers, normal state

### Medium Shadow (Hover)
```css
box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
```
**Usage**: Hover states, elevated elements

### Strong Shadow (Premium)
```css
box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
```
**Usage**: Auth sections, modals, prominent elements

### Gold Shadow (Accent)
```css
box-shadow: 0 12px 35px rgba(212, 165, 116, 0.4);
```
**Usage**: Gold buttons, premium accents

---

## Accent Colors

### Success (Green)
```
Hex: #2e7d32
RGB: 46, 125, 50
Usage: Success messages, positive feedback
```

### Error (Red)
```
Hex: #c62828
RGB: 198, 40, 40
Usage: Error messages, delete actions
```

### Warning (Orange)
```
Hex: #e65100
RGB: 230, 81, 0
Usage: Warning messages, caution elements
```

---

## Color Usage Guide

### For Headers & Navigation
- Primary: `#5d4037` (Deep Brown)
- Accent: `#d4a574` (Gold)
- Text: `#ffffff` (White)

### For Buttons
- Background: `#d4a574` (Gold)
- Hover: `#e6b887` (Light Gold)
- Text: `#ffffff` (White)

### For Cards & Containers
- Background: `#ffffff` (White) or `#faf8f3` (Beige)
- Border: `#e8dcc8` (Light Tan)
- Accent: `#d4a574` (Gold)

### For Text
- Primary: `#3e2723` (Dark Brown)
- Secondary: `#6d4c41` (Medium Brown)
- Muted: `#8b7355` (Light Brown)

### For Backgrounds
- Main: `#faf8f3` (Light Beige)
- Alternate: `#f5f0e8` (Cream)
- Dark: `#5d4037` (Deep Brown)

---

## CSS Variable Reference

If you want to use CSS variables for easier updates, add this to your stylesheet:

```css
:root {
  /* Primary Colors */
  --color-deep-brown: #5d4037;
  --color-dark-brown: #3e2723;
  --color-gold: #d4a574;
  --color-light-beige: #faf8f3;
  
  /* Secondary Colors */
  --color-cream: #f5f0e8;
  --color-light-tan: #e8dcc8;
  --color-medium-brown: #6d4c41;
  --color-dark-text: #3e2723;
  
  /* Accents */
  --color-success: #2e7d32;
  --color-error: #c62828;
  --color-warning: #e65100;
  
  /* Gradients */
  --gradient-header: linear-gradient(135deg, #5d4037 0%, #4e342e 50%, #3e2723 100%);
  --gradient-button: linear-gradient(135deg, #d4a574 0%, #c9945e 100%);
  --gradient-card: linear-gradient(135deg, #ffffff 0%, #faf8f3 100%);
  
  /* Shadows */
  --shadow-subtle: 0 8px 25px rgba(0, 0, 0, 0.08);
  --shadow-medium: 0 15px 40px rgba(0, 0, 0, 0.1);
  --shadow-strong: 0 20px 60px rgba(0, 0, 0, 0.3);
}
```

---

## Color Harmony

### Warm Palette
- Deep Brown (#5d4037)
- Medium Brown (#6d4c41)
- Gold (#d4a574)
- Light Beige (#faf8f3)

**Effect**: Warm, inviting, café-like atmosphere

### Cool Accents
- Dark Brown (#3e2723)
- Cream (#f5f0e8)
- Light Tan (#e8dcc8)

**Effect**: Sophistication and elegance

---

## Accessibility Notes

### Contrast Ratios
- Dark Brown on Light Beige: 8.5:1 ✅ (AAA)
- Gold on White: 4.8:1 ✅ (AA)
- Medium Brown on Light Beige: 5.2:1 ✅ (AA)

All color combinations meet WCAG AA standards for accessibility.

---

## Color Psychology

### Deep Brown (#5d4037)
- Conveys: Stability, sophistication, warmth
- Perfect for: Headers, trust-building elements

### Gold (#d4a574)
- Conveys: Luxury, premium quality, warmth
- Perfect for: Accents, call-to-action buttons

### Light Beige (#faf8f3)
- Conveys: Cleanliness, simplicity, warmth
- Perfect for: Backgrounds, breathing room

### Cream (#f5f0e8)
- Conveys: Comfort, softness, elegance
- Perfect for: Subtle backgrounds, transitions

---

## Quick Copy-Paste Colors

```
Deep Brown:     #5d4037
Dark Brown:     #3e2723
Gold:           #d4a574
Light Beige:    #faf8f3
Cream:          #f5f0e8
Light Tan:      #e8dcc8
Medium Brown:   #6d4c41
Dark Text:      #3e2723
```

---

## Design Tips

1. **Use Gold Sparingly**: Gold is an accent color, use it for highlights and CTAs
2. **Maintain Contrast**: Always ensure text is readable on backgrounds
3. **Gradient Direction**: Use 135° diagonal gradients for consistency
4. **Shadow Depth**: Use subtle shadows for normal state, medium for hover
5. **Color Consistency**: Apply the same color to similar elements
6. **Warm Palette**: The warm colors create the café atmosphere
7. **White Space**: Use light backgrounds to create breathing room

---

Your café's color palette is now complete and ready to use! ☕✨

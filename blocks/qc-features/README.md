# Key Features of Our QC Service Block

A custom Gutenberg block for displaying key features of QC service with circular icons and descriptions.

## Features

- **Customizable Title**: Green uppercase title that stands out
- **Introduction Text**: Multi-paragraph introductory text
- **Circular Feature Items**: Up to 4 circular elements with icons and descriptions
- **Icon Selection**: Choose from predefined icons (search, gears, factory, recommendations)
- **Responsive Design**: Mobile-first responsive layout
- **Accessibility**: Proper semantic HTML and ARIA attributes
- **Localization**: Full support for the 'pichina' text domain

## Block Structure

### Title Section
- Main title in black color
- Uppercase styling
- Centered alignment

### Introduction Section
- Multi-paragraph text
- Centered alignment
- Black text on white background

### Features Section
- Up to 4 circular feature items
- Each item contains:
  - Circular border with black color
  - SVG icon in the center
  - Descriptive text below
- Responsive grid layout

## Available Icons

1. **Search/Eye**: Eye test icon from sprite.svg (`eye-test`)
2. **Gears/Process**: Construction icon from sprite.svg (`construction`)
3. **Factory**: Industry icon from sprite.svg (`industry`)
4. **Recommendations**: Advice icon from sprite.svg (`advice`)

All icons are loaded from the theme's sprite.svg file using the `sprite()` function and SVG `<use>` elements for better performance and consistency.

## Usage

1. Add the block from the "Pichina Blocks" category
2. Configure the title and introduction text
3. Add/edit features with icon selection and descriptions
4. The block will automatically render with the black background and green accents

## Customization

### CSS Classes
- `.qc-features` - Main container
- `.qc-features__title` - Title element
- `.qc-features__intro` - Introduction text container
- `.qc-features__list` - Features list container
- `.qc-features__item` - Individual feature item
- `.qc-features__icon` - Circular icon container
- `.qc-features__text` - Feature description text

### Responsive Breakpoints
- Desktop: 1024px and above
- Tablet: 768px - 1023px
- Mobile: 480px - 767px
- Small Mobile: Below 480px

## File Structure

```
blocks/qc-features/
├── block.json          # Block configuration
├── index.php           # Server-side template
├── edit.js             # Editor interface
├── style.css           # Frontend and editor styles
└── README.md           # This documentation
```

## Dependencies

- WordPress 5.8+
- Gutenberg editor
- Modern browser with CSS Grid support

## Browser Support

- Chrome 57+
- Firefox 52+
- Safari 10.1+
- Edge 16+

## Performance

- Server-side rendering for better performance
- Optimized CSS with minimal overhead
- SVG icons for crisp display at any size
- Responsive images and layouts
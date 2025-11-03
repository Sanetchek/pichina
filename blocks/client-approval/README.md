# Client Approval Block

A custom Gutenberg block for displaying client approval section with image and text, with option to choose image side.

## Features

- **Split Layout**: Image and text content in a side-by-side layout
- **Image Position Control**: Choose whether image appears on left or right side
- **Customizable Content**: Title, description, and button text
- **Image Upload**: Full media library integration with alt text support
- **Button Options**: Link or popup close functionality
- **Responsive Design**: Mobile-first responsive layout
- **Accessibility**: Proper semantic HTML and ARIA attributes
- **Localization**: Full support for the 'pichina' text domain

## Block Structure

### Layout Options
- **Image Left**: Image on the left (60% width), text on the right (40% width)
- **Image Right**: Image on the right (60% width), text on the left (40% width)

### Content Sections
- **Image Section**: Full-width image with object-fit cover
- **Text Section**: Black background with:
  - Green title (uppercase)
  - White description text
  - White button with black border

## Usage

1. Add the block from the "Pichina Blocks" category
2. Configure the title and description text
3. Choose image position (left or right)
4. Upload an image and set alt text
5. Configure button text and URL (or use popup close)
6. The block will automatically render with the split layout

## Customization

### CSS Classes
- `.client-approval` - Main container
- `.client-approval--image-left` - Image on left modifier
- `.client-approval--image-right` - Image on right modifier
- `.client-approval__content` - Content wrapper
- `.client-approval__visual` - Image section
- `.client-approval__text` - Text section
- `.client-approval__title` - Title element
- `.client-approval__description` - Description container
- `.client-approval__button` - Button container
- `.client-approval__btn` - Button element
- `.client-approval__btn--popup-close` - Popup close button modifier

### Responsive Breakpoints
- Desktop: 1024px and above - Side-by-side layout
- Tablet: 768px - 1023px - Side-by-side with adjusted padding
- Mobile: 480px - 767px - Stacked layout (image on top)
- Small Mobile: Below 480px - Stacked with smaller padding

## File Structure

```
blocks/client-approval/
├── block.json          # Block configuration
├── index.php           # Server-side template
├── edit.js             # Editor interface
├── style.css           # Frontend and editor styles
└── README.md           # This documentation
```

## Dependencies

- WordPress 5.8+
- Gutenberg editor
- Modern browser with CSS Flexbox support

## Browser Support

- Chrome 57+
- Firefox 52+
- Safari 10.1+
- Edge 16+

## Performance

- Server-side rendering for better performance
- Optimized CSS with minimal overhead
- Responsive images with object-fit
- Efficient flexbox layouts
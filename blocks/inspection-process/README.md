# Goods Inspection Process Block

A custom Gutenberg block for displaying the goods inspection process with text content and image.

## Features

- Split layout with text on the left and image on the right
- Black text and border as requested
- Responsive design
- Customizable title, description, button text and URL
- Image upload with alt text
- Server-side rendering for better performance
- Localization support

## Usage

1. In the Gutenberg editor, click the "+" button to add a new block
2. Search for "Goods Inspection Process" or look in the "Pichina Blocks" category
3. Add the block to your page or post
4. Configure the content in the block settings panel:
   - **Title**: Main heading text
   - **Description**: Multi-paragraph text content (separate paragraphs with blank lines)
   - **Button Text**: Text for the call-to-action button
   - **Button URL**: Link destination for the button
   - **Image**: Upload and select an image
   - **Image Alt Text**: Accessibility description for the image

## Styling

The block uses the following CSS classes for styling:
- `.inspection-process` - Main container
- `.inspection-process__content` - Content wrapper
- `.inspection-process__text` - Text section
- `.inspection-process__title` - Main heading
- `.inspection-process__description` - Description paragraphs
- `.inspection-process__button` - Button container
- `.inspection-process__btn` - Button element
- `.inspection-process__visual` - Image section
- `.inspection-process__img` - Image element

## Responsive Behavior

- Desktop: Side-by-side layout with text on left, image on right
- Tablet: Maintains side-by-side but with adjusted padding
- Mobile: Stacked layout with image on top, text below

## Technical Details

- Uses server-side rendering for better performance
- Supports full-width and wide alignments
- Compatible with LiteImage plugin for optimized image delivery
- Fallback to WordPress core image functions if LiteImage is not available
- Follows WordPress coding standards and accessibility guidelines
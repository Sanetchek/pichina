(function() {
    'use strict';

    // Check if WordPress block editor is available
    if (typeof wp === 'undefined' || !wp.blocks) {
        return;
    }

    const { registerBlockType } = wp.blocks;
    const { __ } = wp.i18n;
    const { useBlockProps, InspectorControls, MediaUpload, MediaUploadCheck } = wp.blockEditor;
    const { PanelBody, TextControl, TextareaControl, Button, CheckboxControl, RadioControl } = wp.components;
    const { useState } = wp.element;

    registerBlockType('pichina/client-approval', {
        title: __('Client Approval', 'pichina'),
        category: 'pichina',
        icon: 'admin-tools',
        description: __('Display client approval section with image and text, with option to choose image side.', 'pichina'),

        attributes: {
            title: {
                type: 'string',
                default: 'FULL CLIENT APPROVAL BEFORE PROCEEDING'
            },
            description: {
                type: 'string',
                default: 'We do not proceed to shipping without written confirmation from the client on the inspection results. No surprises, no mistakes – full transparency.'
            },
            buttonText: {
                type: 'string',
                default: 'Back to services'
            },
            buttonUrl: {
                type: 'string',
                default: '/services'
            },
            imageId: {
                type: 'number',
                default: 0
            },
            imageAlt: {
                type: 'string',
                default: ''
            },
            imageUrl: {
                type: 'string',
                default: ''
            },
            imageSide: {
                type: 'string',
                default: 'left'
            },
            usePopupClose: {
                type: 'boolean',
                default: false
            }
        },

        edit: function(props) {
            const { attributes, setAttributes } = props;
            const { title, description, buttonText, buttonUrl, imageId, imageAlt, imageUrl, imageSide, usePopupClose } = attributes;

            const blockProps = useBlockProps({
                className: 'client-approval-block-editor'
            });

            // Media upload function
            const onSelectImage = function(media) {
                setAttributes({
                    imageId: media.id,
                    imageAlt: media.alt || '',
                    imageUrl: media.url || media.sizes?.medium?.url || media.sizes?.thumbnail?.url || ''
                });
            };

            // Get image URL from attributes or fallback
            const getImageUrl = function() {
                if (imageUrl) {
                    return imageUrl;
                }
                if (imageId && wp.media) {
                    try {
                        return wp.media.attachment(imageId).get('url') || '';
                    } catch (e) {
                        return '';
                    }
                }
                return '';
            };

            const removeImage = function() {
                setAttributes({
                    imageId: 0,
                    imageAlt: '',
                    imageUrl: ''
                });
            };

            // Image side options
            const imageSideOptions = [
                { label: __('Left', 'pichina'), value: 'left' },
                { label: __('Right', 'pichina'), value: 'right' }
            ];

            return wp.element.createElement('div', blockProps, [
                wp.element.createElement(InspectorControls, { key: 'inspector' }, [
                    wp.element.createElement(PanelBody, {
                        key: 'content',
                        title: __('Content Settings', 'pichina'),
                        initialOpen: true
                    }, [
                        wp.element.createElement(TextControl, {
                            key: 'title',
                            label: __('Title', 'pichina'),
                            value: title,
                            onChange: (value) => setAttributes({ title: value })
                        }),
                        wp.element.createElement(TextareaControl, {
                            key: 'description',
                            label: __('Description', 'pichina'),
                            value: description,
                            onChange: (value) => setAttributes({ description: value }),
                            rows: 4
                        }),
                        wp.element.createElement(TextControl, {
                            key: 'buttonText',
                            label: __('Button Text', 'pichina'),
                            value: buttonText,
                            onChange: (value) => setAttributes({ buttonText: value })
                        }),
                        wp.element.createElement(TextControl, {
                            key: 'buttonUrl',
                            label: __('Button URL', 'pichina'),
                            value: buttonUrl,
                            onChange: (value) => setAttributes({ buttonUrl: value }),
                            disabled: usePopupClose
                        }),
                        wp.element.createElement(CheckboxControl, {
                            key: 'usePopupClose',
                            label: __('Use popup close instead of link', 'pichina'),
                            checked: usePopupClose,
                            onChange: (value) => setAttributes({ usePopupClose: value })
                        })
                    ]),
                    wp.element.createElement(PanelBody, {
                        key: 'layout',
                        title: __('Layout Settings', 'pichina'),
                        initialOpen: true
                    }, [
                        wp.element.createElement(RadioControl, {
                            key: 'imageSide',
                            label: __('Image Position', 'pichina'),
                            selected: imageSide,
                            options: imageSideOptions,
                            onChange: (value) => setAttributes({ imageSide: value })
                        })
                    ]),
                    wp.element.createElement(PanelBody, {
                        key: 'image',
                        title: __('Image Settings', 'pichina'),
                        initialOpen: false
                    }, [
                        wp.element.createElement(MediaUploadCheck, { key: 'media-check' }, [
                            wp.element.createElement(MediaUpload, {
                                key: 'media-upload',
                                onSelect: onSelectImage,
                                allowedTypes: ['image'],
                                value: imageId,
                                render: function(obj) {
                                    return wp.element.createElement('div', { key: 'media-controls' }, [
                                        imageId ? wp.element.createElement('div', {
                                            key: 'image-preview',
                                            style: { marginBottom: '10px' }
                                        }, [
                                            !obj.open && getImageUrl() ? wp.element.createElement('img', {
                                                key: 'preview-img',
                                                src: getImageUrl(),
                                                alt: imageAlt,
                                                style: {
                                                    maxWidth: '100%',
                                                    height: 'auto',
                                                    borderRadius: '4px'
                                                }
                                            }) : null,
                                            obj.open ? wp.element.createElement('div', {
                                                key: 'media-frame',
                                                style: {
                                                    padding: '20px',
                                                    textAlign: 'center',
                                                    color: '#666',
                                                    backgroundColor: '#f0f0f0',
                                                    borderRadius: '4px'
                                                }
                                            }, 'Media Library is open...') : null
                                        ]) : null,
                                        wp.element.createElement(Button, {
                                            key: 'select-button',
                                            onClick: obj.open,
                                            variant: imageId ? 'secondary' : 'primary',
                                            isPrimary: !imageId
                                        }, imageId ? __('Change Image', 'pichina') : __('Select Image', 'pichina')),
                                        imageId ? wp.element.createElement(Button, {
                                            key: 'remove-button',
                                            onClick: removeImage,
                                            variant: 'link',
                                            isDestructive: true,
                                            style: { marginLeft: '10px' }
                                        }, __('Remove Image', 'pichina')) : null
                                    ]);
                                }
                            })
                        ]),
                        wp.element.createElement(TextControl, {
                            key: 'imageAlt',
                            label: __('Image Alt Text', 'pichina'),
                            value: imageAlt,
                            onChange: (value) => setAttributes({ imageAlt: value }),
                            help: __('Describe the image for accessibility', 'pichina')
                        })
                    ])
                ]),
                wp.element.createElement('div', {
                    key: 'preview',
                    className: 'client-approval-preview',
                    style: {
                        padding: '0',
                        backgroundColor: '#f9f9f9',
                        minHeight: '400px',
                        display: 'flex',
                        flexDirection: imageSide === 'right' ? 'row-reverse' : 'row'
                    }
                }, [
                    // Image preview section
                    wp.element.createElement('div', {
                        key: 'image-preview',
                        style: {
                            flex: '0 0 50%',
                            backgroundColor: '#f0f0f0',
                            display: 'flex',
                            alignItems: 'center',
                            justifyContent: 'center',
                            minHeight: '400px',
                            position: 'relative',
                            boxSizing: 'border-box',
                        }
                    }, [
                        imageId ? wp.element.createElement('div', {
                            key: 'image-container',
                            style: {
                                textAlign: 'center',
                                width: '100%',
                                aspectRatio: '1/1',
                                overflow: 'hidden'
                            }
                        }, [
                            getImageUrl() ? wp.element.createElement('img', {
                                key: 'preview-image',
                                src: getImageUrl(),
                                alt: imageAlt || 'Preview image',
                                style: {
                                    width: '100%',
                                    height: '100%',
                                    objectFit: 'cover',
                                    display: 'block',
                                    aspectRatio: '1/1'
                                }
                            }) : wp.element.createElement('div', {
                                key: 'image-loading',
                                style: {
                                    padding: '40px',
                                    color: '#666',
                                    fontSize: '0.9em'
                                }
                            }, 'No image URL available'),
                            wp.element.createElement('div', {
                                key: 'image-info',
                                style: {
                                    position: 'absolute',
                                    top: '10px',
                                    left: '10px',
                                    backgroundColor: 'rgba(0,0,0,0.7)',
                                    color: '#fff',
                                    padding: '5px 10px',
                                    borderRadius: '4px',
                                    fontSize: '0.8em'
                                }
                            }, [
                                wp.element.createElement('div', { key: 'image-id' }, 'ID: ' + imageId),
                                imageAlt ? wp.element.createElement('div', {
                                    key: 'image-alt',
                                    style: { marginTop: '2px' }
                                }, 'Alt: ' + imageAlt) : null
                            ])
                        ]) : wp.element.createElement('div', {
                            key: 'no-image',
                            style: {
                                textAlign: 'center',
                                color: '#999',
                                fontSize: '0.9em'
                            }
                        }, [
                            wp.element.createElement('div', { key: 'no-image-icon' }, '📷'),
                            wp.element.createElement('div', {
                                key: 'no-image-text',
                                style: { marginTop: '5px' }
                            }, 'No image selected')
                        ])
                    ]),
                    // Text preview section
                    wp.element.createElement('div', {
                        key: 'text-preview',
                        style: {
                            flex: '0 0 50%',
                            backgroundColor: '#fff',
                            color: '#000',
                            padding: '40px 30px',
                            display: 'flex',
                            flexDirection: 'column',
                            justifyContent: 'center',
                            boxSizing: 'border-box',
                        }
                    }, [
                        wp.element.createElement('h3', {
                            key: 'preview-title',
                            style: {
                                marginTop: '0',
                                color: '#83b59a',
                                fontSize: '1.4em',
                                textTransform: 'uppercase',
                                fontWeight: 'bold',
                                lineHeight: '1.2',
                                marginBottom: '20px'
                            }
                        }, title),
                        wp.element.createElement('div', {
                            key: 'preview-description',
                            style: {
                                marginBottom: '30px',
                                color: '#000',
                                lineHeight: '1.6',
                                fontSize: '0.95em'
                            }
                        }, description),
                        usePopupClose ? wp.element.createElement('button', {
                            key: 'preview-button',
                            type: 'button',
                            className: 'services-modal__close',
                            style: {
                                display: 'inline-block',
                                padding: '12px 24px',
                                border: '2px solid #000',
                                backgroundColor: 'transparent',
                                color: '#000',
                                textDecoration: 'none',
                                borderRadius: '8px',
                                cursor: 'pointer',
                                fontSize: '0.9em',
                                fontWeight: '600',
                                textTransform: 'uppercase',
                                letterSpacing: '0.5px',
                                alignSelf: 'flex-start'
                            }
                        }, buttonText + ' →') : wp.element.createElement('a', {
                            key: 'preview-button',
                            href: buttonUrl,
                            style: {
                                display: 'inline-block',
                                padding: '12px 24px',
                                border: '2px solid #000',
                                backgroundColor: 'transparent',
                                color: '#000',
                                textDecoration: 'none',
                                borderRadius: '8px',
                                fontSize: '0.9em',
                                fontWeight: '600',
                                textTransform: 'uppercase',
                                letterSpacing: '0.5px',
                                alignSelf: 'flex-start'
                            }
                        }, buttonText + ' →')
                    ])
                ])
            ]);
        },

        save: function() {
            return null;
        }
    });


})();
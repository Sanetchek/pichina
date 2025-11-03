(function() {
    'use strict';

    // Check if WordPress block editor is available
    if (typeof wp === 'undefined' || !wp.blocks) {
        return;
    }

    const { registerBlockType } = wp.blocks;
    const { __ } = wp.i18n;
    const { useBlockProps, InspectorControls, MediaUpload, MediaUploadCheck } = wp.blockEditor;
    const { PanelBody, TextControl, TextareaControl, Button, CheckboxControl } = wp.components;
    const { useState } = wp.element;

    registerBlockType('pichina/inspection-process', {
        title: __('Goods Inspection Process', 'pichina'),
        category: 'pichina',
        icon: 'admin-tools',
        description: __('Display the goods inspection process with text content and image.', 'pichina'),

        attributes: {
            title: {
                type: 'string',
                default: 'GOODS INSPECTION PROCESS (QC)'
            },
            description: {
                type: 'string',
                default: 'Our quality control is not just a technical stage - it\'s one of the core tools for maintaining high standards, on-site reliability, and peace of mind for the client.\n\nEvery product we handle - whether small or large - undergoes a structured and comprehensive inspection process, carried out exclusively by our professional in-house QC team.\n\nOur team visits the factories, conducts physical inspections on-site, documents everything, and maintains full coordination with the client - in real time.'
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
            usePopupClose: {
                type: 'boolean',
                default: false
            }
        },

        edit: function(props) {
            const { attributes, setAttributes } = props;
            const { title, description, buttonText, buttonUrl, imageId, imageAlt, usePopupClose } = attributes;

            const blockProps = useBlockProps({
                className: 'inspection-process-block-editor'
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
                if (attributes.imageUrl) {
                    return attributes.imageUrl;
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
                            help: __('Separate paragraphs with blank lines', 'pichina'),
                            rows: 6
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
                    className: 'inspection-process-preview',
                }, [
                    // Text preview section
                    wp.element.createElement('div', {
                        key: 'text-preview',
                        style: {
                            flex: '1',
                        }
                    }, [
                        wp.element.createElement('h3', {
                            key: 'preview-title',
                            style: { marginTop: '0', color: '#000', fontSize: '1.5em' }
                        }, title),
                        wp.element.createElement('div', {
                            key: 'preview-description',
                            style: {
                                marginBottom: '20px',
                                whiteSpace: 'pre-line',
                                color: '#000',
                                lineHeight: '1.6'
                            }
                        }, description),
                        usePopupClose ? wp.element.createElement('button', {
                            key: 'preview-button',
                            type: 'button',
                            className: 'services-modal__close',
                            style: {
                                display: 'inline-block',
                                padding: '10px 20px',
                                border: '2px solid #000',
                                backgroundColor: 'transparent',
                                color: '#000',
                                textDecoration: 'none',
                                borderRadius: '5px',
                                cursor: 'pointer'
                            }
                        }, buttonText + ' →') : wp.element.createElement('a', {
                            key: 'preview-button',
                            href: buttonUrl,
                            style: {
                                display: 'inline-block',
                                padding: '10px 20px',
                                border: '2px solid #000',
                                backgroundColor: 'transparent',
                                color: '#000',
                                textDecoration: 'none',
                                borderRadius: '5px'
                            }
                        }, buttonText + ' →')
                    ]),
                    // Image preview section
                    wp.element.createElement('div', {
                        key: 'image-preview',
                        style: {
                            flex: '1',
                            display: 'flex',
                            alignItems: 'center',
                            justifyContent: 'center',
                        }
                    }, [
                        imageId ? wp.element.createElement('div', {
                            key: 'image-container',
                            style: { textAlign: 'center', width: '100%' }
                        }, [
                            getImageUrl() ? wp.element.createElement('img', {
                                key: 'preview-image',
                                src: getImageUrl(),
                                alt: imageAlt || 'Preview image',
                                style: {
                                    maxWidth: '100%',
                                    objectFit: 'cover',
                                    borderRadius: '4px',
                                    boxShadow: '0 2px 8px rgba(0,0,0,0.1)'
                                }
                            }) : wp.element.createElement('div', {
                                key: 'image-loading',
                                style: {
                                    padding: '40px',
                                    color: '#666',
                                    fontSize: '0.9em'
                                }
                            }, 'No image URL available'),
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
                    ])
                ])
            ]);
        },

        save: function() {
            return null;
        }
    });


})();
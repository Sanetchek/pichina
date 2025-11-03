(function() {
    'use strict';

    // Check if WordPress block editor is available
    if (typeof wp === 'undefined' || !wp.blocks) {
        return;
    }

    // Load individual SVG icons for QC features
    function loadSVGIcons() {
        // Icon URLs - these will be loaded dynamically
        const iconUrls = {
            'eye-test': '/wp-content/themes/pichina/assets/images/icons/eye-test.svg',
            'construction': '/wp-content/themes/pichina/assets/images/icons/construction.svg',
            'industry': '/wp-content/themes/pichina/assets/images/icons/industry.svg',
            'advice': '/wp-content/themes/pichina/assets/images/icons/advice.svg'
        };

        // Store icon URLs globally for use in preview
        window.qcFeaturesIconUrls = iconUrls;
    }

    // Load icons when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', loadSVGIcons);
    } else {
        loadSVGIcons();
    }

    const { registerBlockType } = wp.blocks;
    const { __ } = wp.i18n;
    const { useBlockProps, InspectorControls } = wp.blockEditor;
    const { PanelBody, TextControl, TextareaControl, Button, ButtonGroup } = wp.components;
    const { useState } = wp.element;

    registerBlockType('pichina/qc-features', {
        title: __('Key Features of Our QC Service', 'pichina'),
        category: 'pichina',
        icon: 'admin-tools',
        description: __('Display key features of QC service with circular icons and descriptions.', 'pichina'),

        attributes: {
            title: {
                type: 'string',
                default: 'KEY FEATURES OF OUR QC SERVICE'
            },
            introText: {
                type: 'string',
                default: 'Every inspection is documented with real-time photos and videos\n\nBefore any shipment, we send the client a detailed report that includes:'
            },
            features: {
                type: 'array',
                default: [
                    {
                        icon: 'search',
                        title: 'Visual documentation of the goods'
                    },
                    {
                        icon: 'gears',
                        title: 'Inspection findings'
                    },
                    {
                        icon: 'factory',
                        title: 'Factory comments'
                    },
                    {
                        icon: 'recommendations',
                        title: 'Action recommendations (if needed)'
                    }
                ]
            }
        },

        edit: function(props) {
            const { attributes, setAttributes } = props;
            const { title, introText, features } = attributes;

            const blockProps = useBlockProps({
                className: 'qc-features-block-editor'
            });

            // Icon options
            const iconOptions = [
                { value: 'search', label: __('Eye Test', 'pichina') },
                { value: 'gears', label: __('Construction', 'pichina') },
                { value: 'factory', label: __('Industry', 'pichina') },
                { value: 'recommendations', label: __('Advice', 'pichina') }
            ];

            // Update feature
            const updateFeature = function(index, field, value) {
                const newFeatures = [...features];
                newFeatures[index] = { ...newFeatures[index], [field]: value };
                setAttributes({ features: newFeatures });
            };

            // Add feature
            const addFeature = function() {
                const newFeatures = [...features, { icon: 'search', title: '' }];
                setAttributes({ features: newFeatures });
            };

            // Remove feature
            const removeFeature = function(index) {
                const newFeatures = features.filter((_, i) => i !== index);
                setAttributes({ features: newFeatures });
            };

            // Get icon ID for sprite
            const getIconId = function(iconName) {
                switch (iconName) {
                    case 'search':
                        return 'eye-test';
                    case 'gears':
                        return 'construction';
                    case 'factory':
                        return 'industry';
                    case 'recommendations':
                        return 'advice';
                    default:
                        return 'eye-test';
                }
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
                            key: 'introText',
                            label: __('Introduction Text', 'pichina'),
                            value: introText,
                            onChange: (value) => setAttributes({ introText: value }),
                            help: __('Separate paragraphs with blank lines', 'pichina'),
                            rows: 4
                        })
                    ]),
                    wp.element.createElement(PanelBody, {
                        key: 'features',
                        title: __('Features', 'pichina'),
                        initialOpen: true
                    }, [
                        ...features.map((feature, index) => [
                            wp.element.createElement('div', {
                                key: `feature-${index}`,
                                style: {
                                    border: '1px solid #ddd',
                                    padding: '15px',
                                    marginBottom: '10px',
                                    borderRadius: '4px',
                                    backgroundColor: '#f9f9f9'
                                }
                            }, [
                                wp.element.createElement('div', {
                                    key: `feature-header-${index}`,
                                    style: {
                                        display: 'flex',
                                        justifyContent: 'space-between',
                                        alignItems: 'center',
                                        marginBottom: '10px'
                                    }
                                }, [
                                    wp.element.createElement('strong', {
                                        key: `feature-label-${index}`
                                    }, `Feature ${index + 1}`),
                                    wp.element.createElement(Button, {
                                        key: `remove-feature-${index}`,
                                        onClick: () => removeFeature(index),
                                        variant: 'link',
                                        isDestructive: true,
                                        style: { padding: '2px 8px' }
                                    }, __('Remove', 'pichina'))
                                ]),
                                wp.element.createElement(ButtonGroup, {
                                    key: `icon-group-${index}`,
                                    style: { marginBottom: '10px' }
                                }, iconOptions.map(option =>
                                    wp.element.createElement(Button, {
                                        key: `icon-${index}-${option.value}`,
                                        isPrimary: feature.icon === option.value,
                                        onClick: () => updateFeature(index, 'icon', option.value),
                                        style: { marginRight: '5px' }
                                    }, option.label)
                                )),
                                wp.element.createElement(TextControl, {
                                    key: `title-${index}`,
                                    label: __('Feature Title', 'pichina'),
                                    value: feature.title,
                                    onChange: (value) => updateFeature(index, 'title', value)
                                })
                            ])
                        ]),
                        wp.element.createElement(Button, {
                            key: 'add-feature',
                            onClick: addFeature,
                            variant: 'secondary',
                            style: { marginTop: '10px' }
                        }, __('Add Feature', 'pichina'))
                    ])
                ]),
                wp.element.createElement('div', {
                    key: 'preview',
                    className: 'qc-features-preview',
                }, [
                    wp.element.createElement('h3', {
                        key: 'preview-title',
                        className: 'qc-features__title',
                    }, title),
                    wp.element.createElement('div', {
                        key: 'preview-intro',
                        className: 'qc-features__intro',
                    }, introText),
                    wp.element.createElement('div', {
                        key: 'preview-features',
                        className: 'qc-features__list',
                    }, features.map((feature, index) =>
                        wp.element.createElement('div', {
                            key: `preview-feature-${index}`,
                            className: 'qc-features__item',
                        }, [
                            wp.element.createElement('div', {
                                key: `preview-icon-${index}`,
                                className: 'qc-features__icon',
                            }, [
                                wp.element.createElement('img', {
                                    key: `preview-icon-${index}`,
                                    src: window.qcFeaturesIconUrls ? window.qcFeaturesIconUrls[getIconId(feature.icon)] : '',
                                    alt: getIconId(feature.icon),
                                    onError: function(e) {
                                        // Fallback to text if image fails to load
                                        e.target.style.display = 'none';
                                        const fallback = e.target.nextSibling;
                                        if (fallback) fallback.style.display = 'block';
                                    }
                                }),
                                wp.element.createElement('div', {
                                    key: `preview-fallback-${index}`,
                                    className: 'qc-features__icon-fallback',
                                }, getIconId(feature.icon).toUpperCase()),
                                wp.element.createElement('div', {
                                    key: `preview-text-${index}`,
                                    className: 'qc-features__text',
                                }, feature.title)
                            ]),
                        ])
                    ))
                ])
            ]);
        },

        save: function() {
            return null;
        }
    });


})();
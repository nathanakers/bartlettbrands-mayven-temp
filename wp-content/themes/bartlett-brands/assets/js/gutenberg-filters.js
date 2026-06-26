function addAttribute(settings, name) {
    if (typeof settings.attributes !== 'undefined') {
        if (['core/image', 'core/embed', 'core-embed/vimeo'].includes(name)) {
            settings.attributes = Object.assign(settings.attributes, {
                removeMarginTopBottom: {
                    type: 'boolean',
                    default: false,
                },
                fullScreenWidth: {
                    type: 'boolean',
                    default: false,
                },
            });
        }
    }
    return settings;
}

const InspectorControl = wp.compose.createHigherOrderComponent((BlockEdit) => {
    return (props) => {
        const { Fragment } = wp.element;
        const { ToggleControl } = wp.components;
        const { InspectorAdvancedControls } = wp.blockEditor;
        const { attributes, setAttributes, isSelected } = props;
        return (
            <Fragment>
                <BlockEdit {...props} />
                {isSelected && (['core/image', 'core/embed', 'core-embed/vimeo'].includes(props.name)) &&
                    <InspectorAdvancedControls>
                        <ToggleControl
                            label={'Full screen width block?'}
                            checked={!!attributes.fullScreenWidth}
                            onChange={(newval) => setAttributes({ fullScreenWidth: !attributes.fullScreenWidth })}
                        />
                        <ToggleControl
                            label={'Remove top & bottom space?'}
                            checked={!!attributes.removeMarginTopBottom}
                            onChange={(newval) => setAttributes({ removeMarginTopBottom: !attributes.removeMarginTopBottom })}
                        />
                    </InspectorAdvancedControls>
                }
            </Fragment>
        );
    };
}, 'InspectorControl');

function saveExtraClass(extraProps, blockType, attributes) {
    const fullScreenWidth = attributes.fullScreenWidth;
    const removeMarginTopBottom = attributes.removeMarginTopBottom;

    if (typeof removeMarginTopBottom !== 'undefined' && fullScreenWidth) {
        extraProps.className = extraProps.className + ' full-screen-width';
    }

    if (typeof removeMarginTopBottom !== 'undefined' && removeMarginTopBottom) {
        extraProps.className = extraProps.className + ' disable-top-bottom-space';
    }
    return extraProps;
}

wp.hooks.addFilter('blocks.registerBlockType', 'bartlett/custom-attributes', addAttribute);
wp.hooks.addFilter('editor.BlockEdit', 'bartlett/inspector-control', InspectorControl);
wp.hooks.addFilter('blocks.getSaveContent.extraProps', 'bartlett/save-props', saveExtraClass);
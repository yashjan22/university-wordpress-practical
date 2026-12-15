/**
 * React Admin Metabox for Program Custom Fields
 *
 * @package University_Programs
 */

import { useState, useEffect } from '@wordpress/element';
import { TextControl, Button, TextareaControl, Panel, PanelBody, PanelRow } from '@wordpress/components';
import './style.css';

const ProgramMetaBox = () => {
    const [metaData, setMetaData] = useState( {
        academicYear: '',
        duration: '',
        contentSections: [],
    } );
    const [isSaving, setIsSaving] = useState( false );
    const [message, setMessage] = useState( '' );

    // Get data from localized script
    const postId = window.programMetaData?.postId;
    const restUrl = window.programMetaData?.restUrl;
    const restNonce = window.programMetaData?.nonce;

    useEffect( () => {
        if ( window.programMetaData ) {
            setMetaData( {
                academicYear: window.programMetaData.academicYear || '',
                duration: window.programMetaData.duration || '',
                contentSections: window.programMetaData.contentSections || [],
            } );
        }
    }, [] );

    // Save meta data to REST API
    const saveMetaData = async () => {
        if ( ! postId || ! restUrl || ! restNonce ) {
            setMessage( 'Error: Missing post ID or REST URL' );
            return;
        }

        setIsSaving( true );
        setMessage( '' );

        try {
            const response = await fetch( `${restUrl}programs/v1/meta/save`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': restNonce,
                },
                body: JSON.stringify( {
                    post_id: postId,
                    academic_year: metaData.academicYear,
                    duration: metaData.duration,
                    content_sections: metaData.contentSections,
                } ),
            } );

            const data = await response.json();

            if ( response.ok ) {
                setMessage( 'Program details saved successfully!' );
            } else {
                setMessage( data.message || 'Error saving program details' );
            }
        } catch ( error ) {
            setMessage( 'Error: Unable to save program details.' );
        } finally {
            setIsSaving( false );
        }
    };

    // Add new content section
    const addSection = () => {
        setMetaData( {
            ...metaData,
            contentSections: [
                ...metaData.contentSections,
                { title: '', description: '', image: 0 },
            ],
        } );
    };

    // Remove content section
    const removeSection = ( index ) => {
        const newSections = metaData.contentSections.filter( ( _, i ) => i !== index );
        setMetaData( { ...metaData, contentSections: newSections } );
    };

    // Update content section
    const updateSection = ( index, field, value ) => {
        const newSections = [...metaData.contentSections];
        newSections[index] = { ...newSections[index], [field]: value };
        setMetaData( { ...metaData, contentSections: newSections } );
    };

    // Move section up
    const moveSectionUp = ( index ) => {
        if ( index === 0 ) return;
        const newSections = [...metaData.contentSections];
        [newSections[index - 1], newSections[index]] = [newSections[index], newSections[index - 1]];
        setMetaData( { ...metaData, contentSections: newSections } );
    };

    // Move section down
    const moveSectionDown = ( index ) => {
        if ( index === metaData.contentSections.length - 1 ) return;
        const newSections = [...metaData.contentSections];
        [newSections[index], newSections[index + 1]] = [newSections[index + 1], newSections[index]];
        setMetaData( { ...metaData, contentSections: newSections } );
    };

    // Open WordPress media library
    const openMediaLibrary = async ( sectionIndex ) => {
        if ( typeof wp === 'undefined' || ! wp.media ) {
            setMessage( 'Error: The WordPress Media Library is unavailable.' );
            return;
        }

        const frame = wp.media( {
            title: 'Select Image',
            button: { text: 'Use this image' },
            multiple: false,
        } );

        frame.on( 'select', () => {
            const attachment = frame.state().get( 'selection' ).first();
            updateSection( sectionIndex, 'image', attachment.id );
            setMessage( '' );
        } );

        frame.open();
    };

    // Toggle section collapse
    const [collapsedSections, setCollapsedSections] = useState( [] );
    const toggleCollapse = ( index ) => {
        if ( collapsedSections.includes( index ) ) {
            setCollapsedSections( collapsedSections.filter( i => i !== index ) );
        } else {
            setCollapsedSections( [ ...collapsedSections, index ] );
        }
    };

    const getImageUrl = ( imageId ) => {
        if ( ! imageId || typeof wp === 'undefined' || ! wp.media ) {
            return '';
        }
        return wp.media.attachment( imageId ).get( 'url' ) || '';
    };

    return (
        <div className="program-metabox">
            <div className="program-metabox-fields">
                <TextControl
                    label="Academic Year"
                    value={ metaData.academicYear }
                    onChange={ ( value ) => setMetaData( { ...metaData, academicYear: value } ) }
                    placeholder="e.g., 2025-26"
                    help="Enter the academic year for this program"
                />

                <TextControl
                    label="Duration"
                    value={ metaData.duration }
                    onChange={ ( value ) => setMetaData( { ...metaData, duration: value } ) }
                    placeholder="e.g., 3 Years"
                    help="Enter the program duration"
                />
            </div>

            <div className="content-sections-wrapper">
                <div className="content-sections-header">
                    <h3>Content Sections</h3>
                    <Button
                        variant="primary"
                        onClick={ addSection }
                        icon="plus"
                    >
                        Add Section
                    </Button>
                </div>

                { metaData.contentSections.length === 0 && (
                    <p className="no-sections">No content sections added yet. Click "Add Section" to create one.</p>
                ) }

                { metaData.contentSections.map( ( section, index ) => {
                    const isCollapsed = collapsedSections.includes( index );
                    return (
                        <Panel key={ index } className="content-section-panel">
                            <PanelBody
                                title={ section.title || `Section ${index + 1}` }
                                initialOpen={ !isCollapsed }
                                onToggle={ () => toggleCollapse( index ) }
                            >
                                <div className="section-controls">
                                    <TextControl
                                        label="Section Title"
                                        value={ section.title }
                                        onChange={ ( value ) => updateSection( index, 'title', value ) }
                                        placeholder="Enter section title"
                                    />

                                    <TextareaControl
                                        label="Description"
                                        value={ section.description }
                                        onChange={ ( value ) => updateSection( index, 'description', value ) }
                                        placeholder="Enter section description"
                                        rows={ 4 }
                                    />

                                    <div className="image-field">
                                        <label>Section Image</label>
                                        { section.image ? (
                                            <div className="image-preview">
                                                { getImageUrl( section.image ) ? <img src={ getImageUrl( section.image ) } alt="Section" /> : <span>Selected image ID: { section.image }</span> }
                                                <Button
                                                    variant="link"
                                                    isDestructive
                                                    onClick={ () => updateSection( index, 'image', 0 ) }
                                                >
                                                    Remove
                                                </Button>
                                            </div>
                                        ) : (
                                            <Button
                                                variant="secondary"
                                                onClick={ () => openMediaLibrary( index ) }
                                            >
                                                Select Image
                                            </Button>
                                        ) }
                                    </div>

                                    <div className="section-actions">
                                        <Button
                                            variant="secondary"
                                            onClick={ () => moveSectionUp( index ) }
                                            disabled={ index === 0 }
                                        >
                                            ↑ Up
                                        </Button>
                                        <Button
                                            variant="secondary"
                                            onClick={ () => moveSectionDown( index ) }
                                            disabled={ index === metaData.contentSections.length - 1 }
                                        >
                                            ↓ Down
                                        </Button>
                                        <Button
                                            variant="link"
                                            isDestructive
                                            onClick={ () => removeSection( index ) }
                                        >
                                            Remove
                                        </Button>
                                    </div>
                                </div>
                            </PanelBody>
                        </Panel>
                    );
                } ) }
            </div>

            <div className="metabox-footer">
                <Button
                    variant="primary"
                    onClick={ saveMetaData }
                    isBusy={ isSaving }
                    disabled={ isSaving }
                >
                    { isSaving ? 'Saving...' : 'Save Program Details' }
                </Button>
                { message && (
                    <span className={ message.includes( 'Error' ) ? 'message error' : 'message success' }>
                        { message }
                    </span>
                ) }
            </div>
        </div>
    );
};

// Mount the component
document.addEventListener( 'DOMContentLoaded', () => {
    const root = document.getElementById( 'program-meta-root' );
    const loading = document.querySelector( '.program-meta-loading' );

    if ( root && typeof wp !== 'undefined' && wp.element ) {
        // Hide loading message
        if ( loading ) {
            loading.style.display = 'none';
        }

        // Render the component
        wp.element.render( <ProgramMetaBox />, root );
    }
} );

export default ProgramMetaBox;

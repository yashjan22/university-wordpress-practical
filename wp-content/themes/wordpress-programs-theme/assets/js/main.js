/**
 * Main theme JavaScript
 * Implements click tracking and Interactivity API functionality
 *
 * @package University_Programs
 */

// Track clicks on [data-track] elements
document.addEventListener( 'click', function( event ) {
    // Find the closest element with data-track attribute
    const trackedElement = event.target.closest( '[data-track]' );

    if ( ! trackedElement ) {
        return;
    }

    // Get tracking data from attribute
    const trackingDataStr = trackedElement.getAttribute( 'data-track' );
    let trackingData;

    try {
        trackingData = JSON.parse( trackingDataStr );
    } catch ( error ) {
        console.error( 'Invalid tracking data:', error );
        return;
    }

    // Send tracking data to server
    sendTrackingData( trackingData );
} );

// Send tracking data to REST endpoint
function sendTrackingData( data ) {
    const endpoint = window.programsData?.rest_url || '/wp-json/programs/v1/track';

    // Use sendBeacon for reliable delivery (works even during navigation)
    const blob = new Blob( [ JSON.stringify( data ) ], { type: 'application/json' } );
    navigator.sendBeacon( endpoint, blob );
}

// Interactivity API store for program filtering
if ( typeof wp !== 'undefined' && wp.interactivity && wp.interactivity.store ) {
    wp.interactivity.store( {
        state: {
            programsFilter: {
                isLoading: false,
                activeFilter: 'all'
            }
        },
        actions: {
            programsFilter: {
                // Filter programs by type
                filterPrograms: ( { event, context } ) => {
                    event.preventDefault();

                    const filter = event.target.getAttribute( 'data-filter' );
                    const url = event.target.getAttribute( 'href' );

                    // Update active filter in state
                    context.activeFilter = filter;

                    // Update URL without page reload
                    if ( window.history && window.history.pushState ) {
                        window.history.pushState( null, '', url );
                    }

                    // Show loading state
                    context.state.isLoading = true;

                    // Fetch programs via REST API
                    fetchPrograms( filter ).then( ( programs ) => {
                        renderFilteredPrograms( programs );
                        context.state.isLoading = false;
                    } ).catch( ( error ) => {
                        console.error( 'Error fetching programs:', error );
                        context.state.isLoading = false;
                        // Fallback: redirect to server-side URL
                        window.location.href = url;
                    } );
                }
            }
        }
    } );
}

// Fetch programs via REST API
async function fetchPrograms( programType = 'all' ) {
    const endpoint = '/wp-json/programs/v1/list';
    const url = programType === 'all' ? endpoint : `${endpoint}?program_type=${programType}`;

    const response = await fetch( url );

    if ( ! response.ok ) {
        throw new Error( 'Failed to fetch programs' );
    }

    const data = await response.json();
    return data.programs || [];
}

// Render filtered programs
function renderFilteredPrograms( programs ) {
    const container = document.querySelector( '.programs-container' );

    if ( ! container ) {
        return;
    }

    if ( programs.length === 0 ) {
        container.innerHTML = '<div class="no-programs-found"><p>No programs found.</p></div>';
        return;
    }

    // Get current filter to decide layout
    const activeFilter = document.querySelector( '.filter-btn.active' )?.getAttribute( 'data-filter' ) || 'all';

    if ( activeFilter === 'all' ) {
        // Group by program type for "All" view
        const undergraduatePrograms = programs.filter( p => p.program_types?.includes( 'Undergraduate' ) );
        const postgraduatePrograms = programs.filter( p => p.program_types?.includes( 'Postgraduate' ) );

        let html = '';

        if ( undergraduatePrograms.length > 0 ) {
            html += '<section class="program-type-section">';
            html += '<h2 class="program-type-heading">Undergraduate Programs</h2>';
            html += '<div class="programs-grid">';
            undergraduatePrograms.forEach( program => {
                html += renderProgramCard( program );
            } );
            html += '</div>';
            html += '</section>';
        }

        if ( postgraduatePrograms.length > 0 ) {
            html += '<section class="program-type-section">';
            html += '<h2 class="program-type-heading">Postgraduate Programs</h2>';
            html += '<div class="programs-grid">';
            postgraduatePrograms.forEach( program => {
                html += renderProgramCard( program );
            } );
            html += '</div>';
            html += '</section>';
        }

        container.innerHTML = html;
    } else {
        // Single type view
        let html = '<div class="programs-grid">';
        programs.forEach( program => {
            html += renderProgramCard( program );
        } );
        html += '</div>';
        container.innerHTML = html;
    }

    // Re-bind tracking for dynamically loaded elements
    bindTrackingToNewElements();
}

// Render program card HTML
function renderProgramCard( program ) {
    const image = program.featured_image ?
        `<div class="program-card-image"><img src="${program.featured_image}" alt="${program.title}"></div>` :
        `<div class="program-card-image program-card-image-placeholder"><div class="placeholder-content"><span class="placeholder-icon">📚</span></div></div>`;

    const programType = program.program_types?.[0] || '';
    const programTypeHtml = programType ?
        `<span class="program-card-type">${programType}</span>` : '';

    const academicYearHtml = program.academic_year ?
        `<span class="program-card-academic-year"><strong>Year:</strong> ${program.academic_year}</span>` : '';

    const durationHtml = program.duration ?
        `<span class="program-card-duration"><strong>Duration:</strong> ${program.duration}</span>` : '';

    const metaHtml = academicYearHtml || durationHtml ?
        `<div class="program-card-meta">${academicYearHtml}${durationHtml}</div>` : '';

    const excerptHtml = program.excerpt ?
        `<div class="program-card-excerpt">${program.excerpt}</div>` : '';

    // Generate tracking data (simplified for dynamic content)
    const trackingData = {
        type: 'click',
        event: 'link',
        link: { label: 'program-card-' + program.title.toLowerCase().replace(/\s+/g, '-') },
        content_data: {
            sectionName: 'programme-listing',
            uiComponent: 'componentCard'
        }
    };

    return `
        <article class="program-card" id="program-${program.id}">
            <a href="${program.permalink}" class="program-card-link" data-track='${JSON.stringify(trackingData)}'>
                ${image}
                <div class="program-card-content">
                    <h3 class="program-card-title">${program.title}</h3>
                    ${programTypeHtml}
                    ${metaHtml}
                    ${excerptHtml}
                    <span class="program-card-link-text">Learn More →</span>
                </div>
            </a>
        </article>
    `;
}

// Bind tracking to new elements added dynamically
function bindTrackingToNewElements() {
    // The event delegation in the main listener handles this automatically
    // This function is kept for potential future enhancements
}

// Initialize on DOM ready
document.addEventListener( 'DOMContentLoaded', function() {
    console.log( 'University Programs theme initialized' );
} );
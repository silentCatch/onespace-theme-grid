/**
 * Replica Taj Times Theme JavaScript
 */

document.addEventListener( 'DOMContentLoaded', function() {
    const themeToggle = document.getElementById( 'themeToggle' );
    const themeIcon = document.getElementById( 'themeIcon' );
    const body = document.body;

    // Check for saved theme preference or default from Customizer
    const defaultTheme = (window.replicaTheme && window.replicaTheme.darkMode) ? window.replicaTheme.darkMode : 'light';
    const savedTheme = localStorage.getItem( 'replicaTheme' ) || defaultTheme;
    if ( savedTheme === 'dark' ) {
        body.classList.add( 'dark-mode' );
        themeIcon.textContent = '☀️';
    }

    // Toggle theme
    if ( themeToggle ) {
        themeToggle.addEventListener( 'click', function() {
            body.classList.toggle( 'dark-mode' );

            // Update icon and save preference
            if ( body.classList.contains( 'dark-mode' ) ) {
                themeIcon.textContent = '☀️';
                localStorage.setItem( 'replicaTheme', 'dark' );
            } else {
                themeIcon.textContent = '🌙';
                localStorage.setItem( 'replicaTheme', 'light' );
            }

            // Save to server via AJAX
            fetch( ajaxurl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=save_theme_preference&theme_mode=' + ( body.classList.contains( 'dark-mode' ) ? 'dark' : 'light' ),
            } );
        } );
    }

    // Hamburger Menu Toggle
    const hamburgerMenu = document.getElementById( 'hamburgerMenu' );
    const mobileNav = document.getElementById( 'mobileNav' );

    if ( hamburgerMenu && mobileNav ) {
        hamburgerMenu.addEventListener( 'click', function() {
            hamburgerMenu.classList.toggle( 'active' );
            mobileNav.classList.toggle( 'active' );
        } );

        // Close mobile nav when clicking outside
        document.addEventListener( 'click', function(e) {
            if ( mobileNav.classList.contains( 'active' ) ) {
                if ( !mobileNav.contains( e.target ) && !hamburgerMenu.contains( e.target ) ) {
                    hamburgerMenu.classList.remove( 'active' );
                    mobileNav.classList.remove( 'active' );
                }
            }
        } );

        // Close mobile nav when clicking on a link
        const mobileNavLinks = mobileNav.querySelectorAll( 'a' );
        mobileNavLinks.forEach( function( link ) {
            link.addEventListener( 'click', function() {
                hamburgerMenu.classList.remove( 'active' );
                mobileNav.classList.remove( 'active' );
            } );
        } );
    }

    // Animated Search functionality
    const searchToggle = document.getElementById( 'searchToggle' );
    const searchInputWrapper = document.getElementById( 'searchInputWrapper' );
    const searchInputAnimated = document.getElementById( 'searchInputAnimated' );
    const searchBar = document.getElementById( 'searchBar' );
    const searchClose = document.getElementById( 'searchClose' );
    const searchInput = document.getElementById( 'searchInput' );
    const searchResults = document.getElementById( 'searchResults' );

    // Toggle animated search
    if ( searchToggle ) {
        searchToggle.addEventListener( 'click', function(e) {
            e.stopPropagation();
            searchInputWrapper.classList.toggle( 'active' );
            if ( searchInputWrapper.classList.contains( 'active' ) ) {
                setTimeout(() => {
                    searchInputAnimated.focus();
                }, 400);
            } else {
                searchInputAnimated.value = '';
            }
        } );
    }

    // Close search when clicking outside
    document.addEventListener( 'click', function(e) {
        if ( searchInputWrapper && searchInputWrapper.classList.contains( 'active' ) ) {
            const searchContainer = document.querySelector( '.search-container' );
            if ( !searchContainer.contains( e.target ) ) {
                searchInputWrapper.classList.remove( 'active' );
                searchInputAnimated.value = '';
            }
        }
    } );

    // Prevent closing when clicking inside search input
    if ( searchInputAnimated ) {
        searchInputAnimated.addEventListener( 'click', function(e) {
            e.stopPropagation();
        } );
    }

    // Legacy search bar functionality (keeping for compatibility)
    if ( searchClose ) {
        searchClose.addEventListener( 'click', function() {
            searchBar.classList.remove( 'active' );
            searchResults.classList.remove( 'active' );
            searchInput.value = '';
            searchResults.innerHTML = '';
        } );
    }

    // Search input with debounce
    let searchTimeout;
    if ( searchInput ) {
        searchInput.addEventListener( 'input', function() {
            clearTimeout( searchTimeout );
            const query = this.value.trim();

            if ( query.length < 2 ) {
                searchResults.classList.remove( 'active' );
                searchResults.innerHTML = '';
                return;
            }

            searchTimeout = setTimeout( function() {
                performSearch( query );
            }, 300 );
        } );
    }

    // Perform search
    function performSearch( query ) {
        fetch( '/wp-json/wp/v2/posts?search=' + encodeURIComponent( query ) + '&per_page=5' )
            .then( response => response.json() )
            .then( posts => {
                if ( posts.length > 0 ) {
                    let html = '';
                    posts.forEach( post => {
                        const title = highlightText( post.title.rendered, query );
                        const excerpt = post.excerpt ? highlightText( stripHtml( post.excerpt.rendered ), query ) : '';
                        
                        html += `
                            <div class="search-result-item">
                                <a href="${post.link}">
                                    <div class="search-result-title">${title}</div>
                                    <div class="search-result-excerpt">${excerpt}</div>
                                </a>
                            </div>
                        `;
                    } );
                    searchResults.innerHTML = html;
                    searchResults.classList.add( 'active' );
                } else {
                    searchResults.innerHTML = '<div class="search-result-item">No results found</div>';
                    searchResults.classList.add( 'active' );
                }
            } )
            .catch( error => {
                console.error( 'Search error:', error );
            } );
    }

    // Highlight matching text
    function highlightText( text, query ) {
        const regex = new RegExp( '(' + escapeRegex( query ) + ')', 'gi' );
        return text.replace( regex, '<span class="search-highlight">$1</span>' );
    }

    // Strip HTML tags
    function stripHtml( html ) {
        const tmp = document.createElement( 'div' );
        tmp.innerHTML = html;
        return tmp.textContent || tmp.innerText || '';
    }

    // Escape regex special characters
    function escapeRegex( string ) {
        return string.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' );
    }

    // Close search when clicking outside
    document.addEventListener( 'click', function( e ) {
        if ( searchBar && searchBar.classList.contains( 'active' ) ) {
            if ( !searchBar.contains( e.target ) && !searchToggle.contains( e.target ) ) {
                searchBar.classList.remove( 'active' );
                searchResults.classList.remove( 'active' );
                searchInput.value = '';
                searchResults.innerHTML = '';
            }
        }
    } );
} );

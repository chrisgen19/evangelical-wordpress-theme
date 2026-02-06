( function() {
    var menuBtn = document.querySelector( '.mobile-menu-btn' );
    var navMenu = document.querySelector( '.nav-menu' );

    if ( ! menuBtn || ! navMenu ) {
        return;
    }

    menuBtn.addEventListener( 'click', function() {
        menuBtn.classList.toggle( 'active' );
        navMenu.classList.toggle( 'active' );
    } );
} )();

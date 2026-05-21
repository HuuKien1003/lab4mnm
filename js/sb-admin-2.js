$(document).ready(function() {
    // Toggle sidebar second-level menu
    $('#side-menu li a').click(function() {
        var nextUl = $(this).next('ul');
        if (nextUl.length) {
            nextUl.slideToggle(200);
            $(this).find('.arrow').toggleClass('active');
        }
    });

    // Auto-open active menu
    $('#side-menu .nav-second-level').each(function() {
        var parent = $(this).parent();
        var activeChild = $(this).find('a').filter(function() {
            return this.href === window.location.href;
        });
        if (activeChild.length) {
            $(this).show();
            parent.find('> a .arrow').addClass('active');
        }
    });
});

$(function () {
    $('#main-menu').smartmenus({
        subMenusSubOffsetX: 1,
        // subMenusSubOffsetY: -8,
        subMenusSubOffsetY: -1,
    });
});

$(function () {
    var $mainMenuState = $('#main-menu-state');
    if ($mainMenuState.length) {
        $mainMenuState.change(function (e) {
            var $menu = $('#main-menu');
            if (this.checked) {
                $menu.hide().slideDown(250, function () {
                    $menu.css('display', '');
                });
            } else {
                $menu.show().slideUp(250, function () {
                    $menu.css('display', '');
                });
            }
        });
        $(window).bind('beforeunload unload', function () {
            if ($mainMenuState[0].checked) {
                $mainMenuState[0].click();
            }
        });
    }
});

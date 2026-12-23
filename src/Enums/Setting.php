<?php

namespace Abather\FilamentPanelCustomizer\Enums;

enum Setting: string
{
    case Locale = 'locale';
    case NavigationPosition = 'navigation_position';
    case ThemeMode = 'theme_mode';
    case DefaultPagination = 'default_pagination';
    case FiltersLayout = 'filters_layout';
    case ModalSlideOver = 'modal_slide_over';
    case SlideOverPosition = 'slide_over_position';
}

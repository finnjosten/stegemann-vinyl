<?php
$isAccount = false;


// Only load admin routes if we're in the dashboard
if (Str::contains(request()->url(), vlxGetEnvString('SETTING_ACCOUNT_URL'))) {
    $accountMenu = \App\Models\Menu::where('location', 'account')->first();
    $adminMenu = \App\Models\Menu::where('location', 'admin')->first();

    $isAccount = true;
}

// Get the main menu
$mainMenu = \App\Models\Menu::where('location', 'main')->first();

// Render menu items recursively
function renderMenuItems($items) {
    if (empty($items)) return;

    foreach ($items as $item) {
        if (empty($item)) continue;

        if (!$item->shouldDisplay()) continue;

        $title = isset($item->title) ? $item->title : $item->name;
        $link = isset($item->link) ? $item->link : (method_exists($item, 'url') ? $item->url() : '#');
        $children = isset($item->children) ? $item->children : [];

        if (count($children) > 0) {
            ?>
                <div class="vlx-navbar__dropdown">
                    <a class="vlx-navbar__link" href="{{ $link }}">
                        <p class="vlx-navbar__text">{{ $title }}</p>
                    </a>
                    <div class="vlx-navbar__dropdown-content">
                        <?php renderMenuItems($children); ?>
                    </div>
                </div>
            <?php
        } else {
            ?>
                <a class="vlx-navbar__link" href="{{ $link }}">
                    <p class="vlx-navbar__text">{{ $title }}</p>
                </a>
            <?php
        }
    }
}
?>

<header class="vlx-navbar">
    <div class="vlx-navbar__container">
        <a class="vlx-navbar__sitename" href="{{ route('redirect.home') }}">
            <h2>{{ vlxGetEnvString('APP_NAME') }}</h2>
        </a>

        <nav class="vlx-navbar__menu">
            @if (isset($accountMenu) && $isAccount)
                {{ renderMenuItems($accountMenu->items); }}
            @endif
            @if (isset($adminMenu) && $isAccount && vlxCheckPermission('menu.admin'))
                {{ renderMenuItems($adminMenu->items); }}
            @endif
            @if (isset($mainMenu) && !$isAccount)
                {{ renderMenuItems($mainMenu->items); }}
            @endif
        </nav>

        <div class="vlx-navbar__toggle">
            <i class="vlx-icon vlx-icon--bars"></i>
        </div>
    </div>
</header>

<script>
    function toggleNav() {
        document.querySelector(".vlx-navbar__menu").classList.toggle("vlx-navbar__menu--open");
    }

    document.querySelector(".vlx-navbar__toggle").addEventListener("click", toggleNav);

    // Close the nav menu when the user clicks outside of it
    document.addEventListener("click", function(event) {
        if (!event.target.closest(".vlx-navbar__container")) {
            document.querySelector(".vlx-navbar__menu").classList.remove("vlx-navbar__menu--open");
        }
    });
</script>

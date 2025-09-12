<?php
global $scdb;
$aul = $_SESSION['aul'];
$auid = $_SESSION['auid'];
$basePath = "/"; // Define your base path here
?>

<!-- Main Navigation -->
<div class="magn8-topbar">
    <div class="magn8-container">
        <ul class="magn8-menu" id="magn8MainMenu">
            <?php
            $headers = $scdb->get_results("SELECT * FROM navigation WHERE isHeader = 1 AND active = 1 ORDER BY ordering ASC;");
            $visibleCount = 0;
            $maxVisibleItems = 10; // Increased from 8 to show more items before "More"
            $totalItems = count($headers);

            foreach ($headers as $key => $header):
                if (checkNavigationAccess($header->ID, $auid, $aul)):
                    // IMPORTANT FIX: Changed filepath to filepath to match your database column name
                    $headerLink = (!empty($header->filepath)) ? $basePath . $header->filepath : "javascript:void(0)";
                    $headerIcon = $header->icon ?? "circle";
                    $visibleCount++;

                    // Check if header has child pages
                    $pages = $scdb->get_results("SELECT * FROM navigation WHERE isHeader = 0 AND parent = '" . $header->ID . "' AND active = 1 ORDER BY ordering ASC;");
                    $hasChildren = is_array($pages) && count($pages) > 0;

                    // Set classes
                    $itemClass = $hasChildren ? 'magn8-item magn8-has-children' : 'magn8-item';

                    // Add 'magn8-hidden' class if it should be in the "More" dropdown
                    if ($visibleCount > $maxVisibleItems && $key < $totalItems - 1) {
                        $itemClass .= ' magn8-hidden';
                    }
            ?>
                    <li class="<?php echo $itemClass; ?>" data-order="<?php echo $header->ordering; ?>">
                        <a href="<?php echo $headerLink; ?>" class="magn8-link">
                            <i class="fas fa-<?php echo $headerIcon; ?> magn8-icon"></i>
                            <span class="magn8-label"><?php echo $header->title; ?></span>
                            <?php if ($hasChildren): ?>
                                <i class="fas fa-chevron-down magn8-arrow"></i>
                            <?php endif; ?>
                        </a>

                        <?php if ($hasChildren): ?>
                            <ul class="magn8-submenu">
                                <?php foreach ($pages as $page):
                                    if (checkNavigationAccess($page->ID, $auid, $aul)):
                                        // IMPORTANT FIX: Changed filepath to filepath to match your database column name
                                ?>
                                        <li class="magn8-subitem">
                                            <a href="<?php echo $basePath . $page->filepath; ?>" class="magn8-sublink">
                                                <?php echo $page->title; ?>
                                            </a>
                                        </li>
                                <?php
                                    endif;
                                endforeach;
                                ?>
                            </ul>
                        <?php endif; ?>
                    </li>
                <?php
                endif;
            endforeach;

            // Add "More" menu if needed
            if ($visibleCount > $maxVisibleItems):
                ?>
                <li class="magn8-item magn8-has-children magn8-more">
                    <a href="javascript:void(0)" class="magn8-link">
                        <i class="fas fa-ellipsis-h magn8-icon"></i>
                        <span class="magn8-label">More</span>
                        <i class="fas fa-chevron-down magn8-arrow"></i>
                    </a>
                    <ul class="magn8-submenu magn8-more-submenu" id="magn8MoreSubmenu"></ul>
                </li>
            <?php endif; ?>
        </ul>

        <!-- Mobile menu toggle button -->
        <button class="magn8-mobile-toggle" id="magn8MenuToggle" aria-label="Toggle navigation menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</div>

<style>
    /* ===== STANDALONE NAVIGATION STYLES ===== */
    /* These class names are all prefixed with 'magn8-' to avoid conflicts */

    /* Base styling */
    .magn8-topbar {
        width: 100%;
        height: 60px;
        background-color: var(--primaryColour, #1976d2);
        position: relative;
        z-index: 999;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .magn8-container {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0;
        position: relative;
        background-color: var(--primaryColour, #1976d2);
    }

    /* Main menu */
    .magn8-menu {
        display: flex;
        list-style: none;
        height: 100%;
        margin: 0;
        padding: 0;
        white-space: nowrap;
        overflow: visible;
        /* Important for dropdown visibility */
        flex-grow: 1;
        justify-content: flex-start;
        /* Align items to the left */
        width: 100%;
    }

    .magn8-item {
        position: relative;
        height: 100%;
        display: flex;
        align-items: center;
        background-color: var(--primaryColour, #1976d2);
        transition: background-color 0.2s ease;
    }

    .magn8-link {
        display: flex;
        align-items: center;
        color: white;
        text-decoration: none;
        padding: 0 16px;
        height: 100%;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .magn8-link:hover,
    .magn8-link:focus {
        background-color: var(--secondaryColour, #0d47a1);
        color: white;
    }

    /* Special classes for current/active page */
    .magn8-link.magn8-active {
        background-color: var(--secondaryColour, #0d47a1);
        color: white;
        font-weight: 600;
    }

    /* Icons */
    .magn8-icon {
        margin-right: 6px;
        font-size: 14px;
    }

    .magn8-arrow {
        margin-left: 5px;
        font-size: 10px;
        transition: transform 0.2s ease;
    }

    /* Improved submenu styling */
    .magn8-submenu {
        position: absolute;
        top: 60px;
        left: 0;
        min-width: 220px;
        background-color: var(--primaryColour, #1976d2);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease, visibility 0.2s ease;
        list-style: none;
        margin: 0;
        padding: 8px 0;
        border-radius: 0 0 6px 6px;
        z-index: 1000;
        border-top: 2px solid rgba(255, 255, 255, 0.2);
    }

    /* Improved submenu reveal animation */
    .magn8-has-children:hover .magn8-submenu {
        opacity: 1;
        visibility: visible;
    }

    .magn8-has-children:hover .magn8-arrow {
        transform: rotate(180deg);
    }

    .magn8-subitem {
        margin: 0;
        padding: 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .magn8-subitem:last-child {
        border-bottom: none;
    }

    .magn8-sublink {
        display: block;
        padding: 12px 16px;
        color: white;
        text-decoration: none;
        transition: all 0.2s ease;
        font-size: 15px;
    }

    .magn8-sublink:hover,
    .magn8-sublink:focus {
        background-color: var(--secondaryColour, #0d47a1);
        color: white;
        padding-left: 20px;
        /* Slight indent on hover */
    }

    /* Hidden items for the "More" menu */
    .magn8-hidden {
        display: none !important;
    }

    /* More menu */
    .magn8-more {
        display: none;
        /* Hidden by default, shown when needed */
    }

    /* Mobile toggle button positioning */
    .magn8-mobile-toggle {
        display: none;
        flex-direction: column;
        justify-content: space-around;
        width: 24px;
        height: 20px;
        background: transparent;
        border: none;
        cursor: pointer;
        padding: 0;
        margin-right: 20px;
        margin-left: auto;
        /* Push to the right */
    }

    .magn8-mobile-toggle span {
        width: 100%;
        height: 3px;
        background-color: white;
        border-radius: 2px;
        transition: all 0.3s ease;
    }

    /* Toggle animation */
    .magn8-mobile-toggle.magn8-active span:nth-child(1) {
        transform: rotate(45deg) translate(5px, 5px);
    }

    .magn8-mobile-toggle.magn8-active span:nth-child(2) {
        opacity: 0;
    }

    .magn8-mobile-toggle.magn8-active span:nth-child(3) {
        transform: rotate(-45deg) translate(5px, -5px);
    }

    /* Nested submenu in More dropdown */
    .magn8-nested-submenu {
        position: absolute;
        left: 100%;
        top: 0;
        min-width: 200px;
        background-color: var(--primaryColour, #1976d2);
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease;
        list-style: none;
        margin: 0;
        padding: 5px 0;
        border-radius: 0 4px 4px 0;
        border-left: 2px solid rgba(255, 255, 255, 0.2);
    }

    .magn8-subitem.magn8-has-children:hover .magn8-nested-submenu {
        opacity: 1;
        visibility: visible;
    }

    /* FIX for submenus that would extend beyond the right edge */
    .magn8-has-children:last-child .magn8-submenu,
    .magn8-has-children:nth-last-child(2) .magn8-submenu,
    .magn8-has-children:nth-last-child(3) .magn8-submenu,
    .magn8-more .magn8-submenu {
        left: auto;
        right: 0;
        border-radius: 0 0 0 6px;
    }

    /* For nested submenus on the right side */
    .magn8-has-children:last-child .magn8-nested-submenu,
    .magn8-has-children:nth-last-child(2) .magn8-nested-submenu,
    .magn8-has-children:nth-last-child(3) .magn8-nested-submenu,
    .magn8-more .magn8-nested-submenu {
        left: auto;
        right: 100%;
        border-radius: 4px 0 0 4px;
        border-right: 2px solid rgba(255, 255, 255, 0.2);
        border-left: none;
    }

    /* Responsive styles */
    @media screen and (max-width: 1024px) {
        .magn8-mobile-toggle {
            display: flex;
        }

        .magn8-menu {
            position: absolute;
            top: 60px;
            left: -100%;
            width: 280px;
            height: auto;
            max-height: calc(100vh - 60px);
            flex-direction: column;
            background-color: var(--primaryColour, #1976d2);
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
            transition: left 0.3s ease;
            overflow-y: auto;
            z-index: 1000;
        }

        .magn8-menu.magn8-active {
            left: 0;
        }

        .magn8-item {
            width: 100%;
            height: auto;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .magn8-link {
            width: 100%;
            padding: 15px;
            justify-content: flex-start;
        }

        .magn8-submenu {
            position: static;
            width: 100%;
            max-height: 0;
            padding: 0;
            box-shadow: none;
            overflow: hidden;
            opacity: 1;
            visibility: hidden;
            transition: max-height 0.3s ease;
            border-radius: 0;
            border-top: none;
        }

        .magn8-has-children.magn8-open .magn8-submenu {
            max-height: 500px;
            visibility: visible;
            padding: 5px 0;
            background-color: rgba(0, 0, 0, 0.1);
        }

        .magn8-has-children.magn8-open .magn8-arrow {
            transform: rotate(180deg);
        }

        .magn8-sublink {
            padding-left: 32px;
        }

        .magn8-arrow {
            margin-left: auto;
        }

        /* In mobile view, show all items */
        .magn8-hidden {
            display: flex !important;
        }

        /* Hide the "More" menu in mobile */
        .magn8-more {
            display: none !important;
        }
    }

    /* Medium screen optimizations - hide icons to save space */
    @media screen and (min-width: 768px) and (max-width: 1023px) {
        .magn8-icon {
            display: none;
        }

        .magn8-arrow {
            display: inline-block;
        }

        .magn8-link {
            padding: 0 12px;
        }
    }

    /* Small screen optimizations */
    @media screen and (min-width: 480px) and (max-width: 767px) {
        .magn8-link {
            padding: 0 10px;
            font-size: 14px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Base path for JavaScript to use
        const basePath = '<?php echo $basePath; ?>';

        // Get DOM elements
        const menuToggle = document.getElementById('magn8MenuToggle');
        const mainMenu = document.getElementById('magn8MainMenu');
        const moreSubmenu = document.getElementById('magn8MoreSubmenu');
        const moreMenu = document.querySelector('.magn8-more');

        // Function to check and fix submenu positions
        function getBoundingRectangle(element) {
            return element.getBoundingClientRect();
        }

        function checkSubmenuPosition() {
            const submenus = document.querySelectorAll('.magn8-submenu');
            const windowWidth = window.innerWidth;

            submenus.forEach(submenu => {
                const parent = submenu.closest('.magn8-item');
                if (!parent) return;

                const rect = getBoundingRectangle(submenu);

                // If submenu extends beyond right edge
                if (rect.right > windowWidth) {
                    // For direct children of main menu
                    if (parent.parentElement.id === 'magn8MainMenu') {
                        submenu.style.left = 'auto';
                        submenu.style.right = '0';
                        submenu.style.borderRadius = '0 0 0 6px';
                    }
                    // For nested submenus
                    else if (parent.closest('.magn8-submenu')) {
                        submenu.style.left = 'auto';
                        submenu.style.right = '100%';
                        submenu.style.borderRadius = '4px 0 0 4px';
                        submenu.style.borderRight = '2px solid rgba(255, 255, 255, 0.2)';
                        submenu.style.borderLeft = 'none';
                    }
                }
            });
        }

        // Handle mobile menu toggle
        if (menuToggle && mainMenu) {
            menuToggle.addEventListener('click', function() {
                mainMenu.classList.toggle('magn8-active');
                this.classList.toggle('magn8-active');
            });
        }

        // Handle submenu toggle on mobile
        const subMenuParents = document.querySelectorAll('.magn8-has-children');
        subMenuParents.forEach(item => {
            const link = item.querySelector('.magn8-link');
            if (link) {
                link.addEventListener('click', function(e) {
                    // Only handle this in mobile view
                    if (window.innerWidth <= 1024) {
                        // Prevent navigation if it's a dropdown toggle
                        if (this.getAttribute('href') === 'javascript:void(0)') {
                            e.preventDefault();
                        }

                        // Toggle the dropdown
                        item.classList.toggle('magn8-open');
                        e.stopPropagation();
                    }
                });
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            if (mainMenu && mainMenu.classList.contains('magn8-active') &&
                !e.target.closest('.magn8-menu') &&
                !e.target.closest('.magn8-mobile-toggle')) {
                mainMenu.classList.remove('magn8-active');
                if (menuToggle) {
                    menuToggle.classList.remove('magn8-active');
                }
            }
        });

        // Handle "More" menu population
        function updateMoreMenu() {
            if (!moreSubmenu || !moreMenu) return;

            // Get all hidden items
            const hiddenItems = document.querySelectorAll('.magn8-hidden');

            // Show/hide "More" menu based on whether we have hidden items
            if (hiddenItems.length > 0) {
                moreMenu.style.display = 'flex';

                // Clear the more submenu
                moreSubmenu.innerHTML = '';

                // Add each hidden item to the "More" dropdown
                hiddenItems.forEach(item => {
                    const link = item.querySelector('.magn8-link');
                    const label = item.querySelector('.magn8-label').textContent;
                    const href = link.getAttribute('href');

                    // Create the clone menu item
                    const newItem = document.createElement('li');
                    newItem.className = 'magn8-subitem';
                    newItem.innerHTML = `<a href="${href}" class="magn8-sublink">${label}</a>`;

                    // Add to the "More" submenu
                    moreSubmenu.appendChild(newItem);

                    // If original item had a submenu, clone it
                    const submenu = item.querySelector('.magn8-submenu');
                    if (submenu && submenu.children.length > 0) {
                        const subItems = Array.from(submenu.children);
                        if (subItems.length > 0) {
                            // Create a nested dropdown in the More menu
                            const nestedItem = document.createElement('li');
                            nestedItem.className = 'magn8-subitem magn8-has-children';

                            const nestedLink = document.createElement('a');
                            nestedLink.href = href;
                            nestedLink.className = 'magn8-sublink';
                            nestedLink.textContent = label;

                            const nestedSubmenu = document.createElement('ul');
                            nestedSubmenu.className = 'magn8-nested-submenu';

                            // Add all subitems to the nested submenu
                            subItems.forEach(subItem => {
                                const subLink = subItem.querySelector('a');
                                if (subLink) {
                                    const newSubItem = document.createElement('li');
                                    newSubItem.className = 'magn8-subitem';
                                    newSubItem.innerHTML = `<a href="${subLink.getAttribute('href')}" class="magn8-sublink">${subLink.textContent}</a>`;
                                    nestedSubmenu.appendChild(newSubItem);
                                }
                            });

                            // Replace the simple link with the nested dropdown
                            moreSubmenu.removeChild(newItem);
                            nestedItem.appendChild(nestedLink);
                            nestedItem.appendChild(nestedSubmenu);
                            moreSubmenu.appendChild(nestedItem);
                        }
                    }
                });

                // Check submenu positions after updating the More menu
                setTimeout(checkSubmenuPosition, 50);
            } else {
                moreMenu.style.display = 'none';
            }
        }

        // Calculate which items should be visible vs hidden
        function calculateVisibleItems() {
            // Only run in desktop view
            if (window.innerWidth <= 1024) return;

            const menuContainer = document.querySelector('.magn8-container');
            if (!menuContainer) return;

            const menuItems = Array.from(document.querySelectorAll('.magn8-item:not(.magn8-more):not(.magn8-hidden)'));
            const hiddenItems = Array.from(document.querySelectorAll('.magn8-hidden'));

            // First, reset all items to their normal state
            const allItems = [...menuItems, ...hiddenItems];
            allItems.forEach(item => {
                item.classList.remove('magn8-hidden');
            });

            // Calculate available width - using more restrictive width for safety
            const containerWidth = menuContainer.offsetWidth - 100; // Extra buffer to prevent overflow
            const moreButtonWidth = moreMenu ? moreMenu.offsetWidth : 0;
            const mobileToggleWidth = menuToggle ? menuToggle.offsetWidth + 20 : 0;
            const availableWidth = containerWidth - mobileToggleWidth - 30; // 30px buffer

            let totalWidth = 0;
            let lastVisibleIndex = menuItems.length - 1;

            // Find out how many items can fit
            for (let i = 0; i < allItems.length; i++) {
                totalWidth += allItems[i].offsetWidth;
                if (totalWidth > availableWidth) {
                    lastVisibleIndex = i - 1;
                    break;
                }
            }

            // Always show at least 3 items
            lastVisibleIndex = Math.max(2, lastVisibleIndex);

            // If we need the "More" menu
            if (lastVisibleIndex < allItems.length - 1) {
                // Show the More menu item
                if (moreMenu) moreMenu.style.display = 'flex';

                // Hide items that don't fit
                allItems.forEach((item, index) => {
                    if (index > lastVisibleIndex) {
                        item.classList.add('magn8-hidden');
                    } else {
                        item.classList.remove('magn8-hidden');
                    }
                });

                // Update the "More" submenu
                updateMoreMenu();
            } else {
                // Hide the "More" menu if all items fit
                if (moreMenu) moreMenu.style.display = 'none';
            }
        }

        // Handle window resize
        window.addEventListener('resize', function() {
            calculateVisibleItems();
            checkSubmenuPosition();
        });

        // Highlight active page based on current URL
        function highlightActivePage() {
            const currentPath = window.location.pathname;
            const links = document.querySelectorAll('.magn8-link, .magn8-sublink');

            links.forEach(link => {
                const href = link.getAttribute('href');
                if (href && href !== 'javascript:void(0)' && currentPath.includes(href)) {
                    link.classList.add('magn8-active');

                    // If it's a submenu item, also highlight the parent
                    const parent = link.closest('.magn8-submenu')?.parentElement;
                    if (parent) {
                        const parentLink = parent.querySelector('.magn8-link');
                        if (parentLink) {
                            parentLink.classList.add('magn8-active');
                        }
                    }
                }
            });
        }

        // Initialize the navigation
        setTimeout(checkSubmenuPosition, 200); // Check submenu positions after DOM is fully loaded
        setTimeout(calculateVisibleItems, 100); // Calculate visible items after DOM is ready
        highlightActivePage();
    });
</script>
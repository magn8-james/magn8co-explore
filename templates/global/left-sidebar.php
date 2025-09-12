<?php
global $scdb;

$aul = $_SESSION['aul'];
$auid = $_SESSION['auid'];

// has-arrow

?>
<aside class="left-sidebar">
    <div class="scroll-sidebar">
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                <?php
                    $headers = $scdb->get_results("SELECT * FROM navigation WHERE isHeader = 1 AND active = 1 ORDER BY ordering ASC;");

                    foreach ($headers as $key => $header) 
                    {
                        if (checkNavigationAccess($header->ID, $auid, $aul))
                        {
                            $headerLink = $header->filePath != "" ? $header->filePath : "javascript:void(0)";
                            $headerIcon = $header->icon != "" ? $header->icon : "warning";
                    
                            $pagesHTML = <<<HTML
                            HTML;
                    
                            $pages = $scdb->get_results("SELECT * FROM navigation WHERE isHeader = 0 AND parent = '" . $header->ID . "' AND active = 1 ORDER BY ordering ASC;");
                            
                            if (is_array($pages))
                            {
                                $pagesHTML = <<<HTML
                                    <ul aria-expanded="false" class="collapse sidebar-branding">
                                HTML;
                    
                                foreach ($pages as $page) 
                                {
                                    if (checkNavigationAccess($page->ID, $auid, $aul))
                                    {
                                        $pagesHTML .= <<<HTML
                                            <li><a href="{$page->filePath}">{$page->title}</a></li>
                                        HTML;
                                    }
                                }
                    
                                $pagesHTML .= <<<HTML
                                    </ul>
                                HTML;
                            }
                            
                            $headerHTML = <<<HTML
                                <li class="sidebar-item">
                                    <a class="waves-effect waves-dark" href="{$headerLink}" aria-expanded="false">
                                        <i class="fas fa-lg fa-{$headerIcon}"></i>
                                        <span class="hide-menu">{$header->title}</span>
                                    </a>
                                    {$pagesHTML}
                                </li>
                            HTML;

                            echo $headerHTML;
                        }
                    }
                ?>
            </ul>
        </nav>
    </div>
</aside>

<div class="scroll-fix"></div>

<Script>
    // Replace the current Script block with this improved version
    document.addEventListener("DOMContentLoaded", function() {
        // Get relevant elements
        const sidebar = document.querySelector(".left-sidebar");
        const scrollFix = document.querySelector(".scroll-fix");
        const mainContent = document.querySelector(".page-wrapper") || document.body;

        // Calculate sidebar height dynamically
        function updateScrollFix() {
            // Get the computed height of the sidebar
            const sidebarHeight = sidebar ? sidebar.scrollHeight : 0;
            const windowHeight = window.innerHeight;
            const contentHeight = mainContent.scrollHeight;
            const scrollPosition = window.scrollY;
            const bottomOfPage = scrollPosition + windowHeight >= contentHeight - 20;

            // Adjust scroll fix only when needed
            if (sidebarHeight > windowHeight && !bottomOfPage) {
                // Calculate how much padding we need to ensure content is visible
                const requiredPadding = Math.min(
                    sidebarHeight - windowHeight + 50, // Add extra padding
                    100 // Maximum padding to prevent excessive spacing
                );
                scrollFix.style.height = requiredPadding + 'px';
            } else {
                // No fix needed when at the bottom of the page or sidebar fits
                scrollFix.style.height = '0px';
            }
        }

        // Listen for scroll and resize events
        window.addEventListener("scroll", updateScrollFix);
        window.addEventListener("resize", updateScrollFix);

        // Initial update
        updateScrollFix();
    });
</Script>
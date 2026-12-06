/**
 * Phoca Top Menu - open submenus to the left when the menu is near the right edge.
 * Loaded only when the parameter "open_left_at_edge" is enabled.
 * Adds/removes the class "menu-near-right-edge" on #phtopmenu (styled in main.css).
 */
document.addEventListener('DOMContentLoaded', function () {
  const EDGE_THRESHOLD = 180; // Distance in px from the right viewport edge
  const menuContainer = document.querySelector('#phtopmenu');
  const lastMenuItem = document.querySelector('#phtopmenu .navbar-nav > li.dropdown:last-child');

  function updateMenuEdgeState() {
    if (!menuContainer || !lastMenuItem) return;

    if (window.innerWidth < 992) {
      menuContainer.classList.remove('menu-near-right-edge');
      return;
    }

    const rect = lastMenuItem.getBoundingClientRect();
    const distanceFromRight = window.innerWidth - rect.right;

    if (distanceFromRight < EDGE_THRESHOLD) {
      menuContainer.classList.add('menu-near-right-edge');
    } else {
      menuContainer.classList.remove('menu-near-right-edge');
    }
  }

  updateMenuEdgeState();
  window.addEventListener('resize', updateMenuEdgeState);
});

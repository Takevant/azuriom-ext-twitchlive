<script>
    (function () {
        var url = @json($url);
        var label = @json(trans('tkt-twitch-live::messages.badge', ['count' => $count]));
        var links = document.querySelectorAll('a[href="' + url + '"]');

        links.forEach(function (link) {
            if (link.querySelector('.tkt-twitch-live-badge') || !link.closest('nav, header, .navbar')) {
                return;
            }

            var badge = document.createElement('span');
            badge.className = 'badge rounded-pill ms-1 text-bg-danger tkt-twitch-live-badge';
            badge.title = label;
            badge.setAttribute('aria-label', label);
            badge.textContent = @json((string) $count);
            link.appendChild(badge);

            // When the link is inside a dropdown, also flag the dropdown toggle.
            var dropdown = link.closest('.dropdown');
            var toggle = dropdown ? dropdown.querySelector('.dropdown-toggle') : null;

            if (toggle && !toggle.querySelector('.tkt-twitch-live-badge')) {
                var dot = badge.cloneNode(true);
                toggle.appendChild(dot);
            }
        });
    })();
</script>

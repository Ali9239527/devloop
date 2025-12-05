<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initially activate the first tab and content
        const tabs = document.querySelectorAll('.nav-link');
        const tabContents = document.querySelectorAll('.tab-pane');

        tabs.forEach(tab => {
            tab.addEventListener('click', function(e) {
                // Remove active class from all tabs and content
                tabs.forEach(t => t.classList.remove('active'));
                tabContents.forEach(content => content.classList.remove('show', 'active'));

                // Add active class to the clicked tab
                tab.classList.add('active');

                // Find the corresponding content by ID and add active and show classes
                const targetContent = document.querySelector(tab.getAttribute('href'));
                targetContent.classList.add('show', 'active');

                e.preventDefault();
            });
        });

        // Automatically activate the first tab and content when the page loads
        if (tabs.length > 0) {
            tabs[0].classList.add('active');
            tabContents[0].classList.add('show', 'active');
        }
    });
</script>

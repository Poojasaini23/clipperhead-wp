<!-- footer -->
<?php wp_footer(); ?>
<footer>

    <div class="container">
        <div class="row footer-description">
            <div class="col-md-12 footer-content">
                <?php the_field("footer_content", "option"); ?>
            </div>
        </div>
    </div>

    <div class="footer-background-image">
        <img src="<?php the_field("footer_background_image"); ?>" alt="">
    </div>

</footer>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var links = document.querySelectorAll('#navbarMobile a');
    var toggle = document.getElementById('toggle');

    links.forEach(function(link) {
        link.addEventListener('click', function() {
            toggle.checked = false;
        });
    });
});
</script>

</body>

</html>
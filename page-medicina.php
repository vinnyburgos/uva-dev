<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Medicina 
?>

<script>
    $(document).ready(function() {
        function getParameterByName(name, url) {
            if (!url) url = window.location.href;
            name = name.replace(/[\[\]]/g, '\\$&');
            var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
                results = regex.exec(url);
            if (!results) return null;
            if (!results[2]) return '';
            return decodeURIComponent(results[2].replace(/\+/g, ' '));
        }

        var url = '';
        if (getParameterByName('utm_source')) url = url + '&utm_source=' + getParameterByName('utm_source');
        if (getParameterByName('utm_medium')) url = url + '&utm_medium=' + getParameterByName('utm_medium');
        if (getParameterByName('utm_campaign')) url = url + '&utm_campaign=' + getParameterByName('utm_campaign');
        if (getParameterByName('utm_content')) url = url + '&utm_content=' + getParameterByName('utm_content') + '&fonte=' + getParameterByName('utm_content');

        document.querySelectorAll('a[href^="https://uva.econrio.com.br/modulo/login/src/view/action/LoginIniciaAction.php?codEvento=23047"]').forEach(function(e) {
            e.href = e.href + ((e.href.search(/\?/) < 0) ? '?' : '') + url;
        });
    });
</script>

<?php include 'tools/youtube-embed.php'; ?>


<main class="page-medicina">
    <div class="main-slider__wrapper">
        <?php include 'slider.php'; ?>
    </div>
    <?php include 'stats.php'; ?>
    <?php include 'template-part/pages/medicina/tabs.php'; ?>
    <?php include 'template-part/pages/medicina/discover-our-spaces.php'; ?>
    <?php include 'template-part/pages/medicina/selective-process.php'; ?>

    <?php include 'template-part/pages/medicina/depoimentos.php'; ?>

    <?php include 'template-part/pages/medicina/know.php'; ?>
    <?php include 'template-part/pages/medicina/partnerships.php'; ?>

    <!-- ?php include 'doubts.php'; ?-->

    <?php include 'modais.php'; ?>
</main>



<?php get_footer(); ?>

<script src=""></script>
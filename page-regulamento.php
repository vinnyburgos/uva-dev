<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Regulamento ?>

<?php
$titulo_regulamentos = get_field("titulo_regulamentos");
$texto_regulamentos = get_field("texto_regulamentos");
?>

<style>
    body {
    	background-color:#f4f4f4!important;
    }
</style>
<section class="tradition" style="margin-bottom:100px;">
    <div class="wrapper" style="display:block;">
        <h1 class="course-suggestions__title">
        <?php echo $titulo_regulamentos; ?>    
    	</h1>
        <p id="regulamentosP" style="font-size:20px; color: #7b7b7b;"><?php echo $texto_regulamentos; ?>
</p>
    </div>
</section>
    
    
    
    
<?php get_footer(); ?>
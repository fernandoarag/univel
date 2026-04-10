<?php
// Template Name: 404
get_header('', array('style' => '404')); ?>

<section class="s-hero">
    <div class="container">
        <img class="s-hero__ilustra" src="<?php echo get_template_directory_uri() ?>/assets/svg/ilustra-error-404.svg" alt="Ilustração de erro" title="Ilustração de erro" />
        <p class="s-hero__description">Página não encontrada! <strong>Erro 404</strong></p>
        <a data-arrow="left" href="<?php echo get_home_url( )?>" class="s-hero__btn">Voltar para home</a>
    </div>
</section>      

<?php get_footer( '', array('script' => '404')); ?>
<?php global $title, $subtitle;?>
<div class="title mb-16">
    <div class="container">
        <h1 class="font-bold text-5xl text-center tracking-tighter"><?php echo $title;?></h1>

        <?php if($subtitle) {?>
        <p class="text-center mt-4"><?php echo $subtitle;?></p>
        <?php }?>
    </div>
</div>
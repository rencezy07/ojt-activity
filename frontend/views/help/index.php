<?php

use yii\helpers\Html;

$this->title = 'Help Center';
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="help-index">
    <h1><?= Html::encode($this->title); ?></h1>

    <p>
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed posuere id lorem sit amet blandit. Maecenas id
        turpis
        cursus, finibus dolor in, rutrum tortor. Aliquam auctor eros at auctor congue. Aliquam volutpat, dui id
        imperdiet
        efficitur, felis ante condimentum odio, in elementum libero velit feugiat lectus. Pellentesque dapibus mauris ac
        magna tincidunt, non dapibus tellus condimentum. Phasellus libero risus, sollicitudin vel augue et, dapibus
        gravida
        lorem. Morbi vestibulum nulla felis, porta varius felis semper in. Nullam vulputate libero vel ante feugiat
        dignissim.
    </p>
    <p>
        Sed vulputate vestibulum metus ac lacinia. Fusce dapibus ultrices cursus. Vivamus venenatis felis dolor, eu
        lacinia mauris malesuada nec. Interdum et malesuada fames ac ante ipsum primis in faucibus. In ut ipsum in nunc
        blandit commodo. Ut convallis leo quis blandit maximus. Praesent feugiat, ex a convallis aliquet, purus risus
        posuere sapien, sit amet tincidunt diam dolor in purus. In fringilla sapien ac porttitor pellentesque. Phasellus
        tincidunt dolor id lorem accumsan, ac ultricies tellus congue. Proin dapibus ipsum ac placerat rhoncus. Nullam
        mi turpis, molestie vitae felis ac, mattis mattis lacus.
    </p>

    <div>
        <?= Html::a('Account Settings', ['help/account-settings']) ?>
    </div>

    <div>
        <?= Html::a('Login and Security', ['help/login-and-security']) ?>
    </div>

    <div>
        <?= Html::a('Privacy Policy', ['site/privacy-policy']) ?>
    </div>


</div>
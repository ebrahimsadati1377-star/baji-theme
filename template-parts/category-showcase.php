<?php
/** Product category showcase. @package BajiStyle */
if ( ! defined( 'ABSPATH' ) || ! class_exists( 'WooCommerce' ) ) { return; }
$categories = get_terms(array(
    'taxonomy'=>'product_cat','hide_empty'=>true,'parent'=>0,
    'exclude'=>array(get_option('default_product_cat',0)),
    'orderby'=>'menu_order','order'=>'ASC',
));
if ( is_wp_error($categories) || empty($categories) ) { return; }

$categories = array_values(
    array_filter(
        $categories,
        static function( $category ) {
            return 'کلاه' !== trim( (string) $category->name )
                && 'hat' !== sanitize_title( (string) $category->slug );
        }
    )
);

if ( empty( $categories ) ) { return; }
?>
<section class="baji-category-showcase" aria-labelledby="baji-category-title">
<style id="baji-category-navigation-refresh">
.baji-category-showcase{padding:22px 0 28px;background:#fff}.baji-category-showcase__head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px}.baji-category-showcase__title{margin:0;font-size:18px;font-weight:900;color:#211b1b;letter-spacing:-.02em}.baji-category-showcase__hint{font-size:11px;color:#8c7b78}.baji-category-grid{display:grid;grid-template-columns:1fr;gap:12px}.baji-category-card{position:relative;display:block;overflow:hidden;border-radius:15px;background:#f3e4da;aspect-ratio:3.8/1;text-decoration:none!important;box-shadow:0 3px 12px rgba(61,35,31,.07);isolation:isolate;transition:transform .2s ease,box-shadow .2s ease}.baji-category-card:active{transform:scale(.985)}.baji-category-card__image{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;transition:transform .35s ease}.baji-category-card:hover .baji-category-card__image{transform:scale(1.035)}.baji-category-card--overshirt .baji-category-card__image{object-fit:cover!important;object-position:center!important;transform:none!important}.baji-category-card--overshirt:hover .baji-category-card__image{transform:none!important}.baji-category-card--overshirt .baji-category-card__shade,.baji-category-card--overshirt .baji-category-card__content{display:none!important}.baji-category-card--overall .baji-category-card__image{object-fit:cover!important;object-position:center!important;transform:none!important}.baji-category-card--overall:hover .baji-category-card__image{transform:none!important}.baji-category-card--overall .baji-category-card__shade,.baji-category-card--overall .baji-category-card__content{display:none!important}.baji-category-card--manto .baji-category-card__image{object-fit:cover!important;object-position:center!important;transform:none!important}.baji-category-card--manto:hover .baji-category-card__image{transform:none!important}.baji-category-card--manto .baji-category-card__shade,.baji-category-card--manto .baji-category-card__content{display:none!important}.baji-category-card--tshirt .baji-category-card__shade,.baji-category-card--tshirt .baji-category-card__content{display:none!important}.baji-category-card--tshirt .baji-category-card__image{transform:none!important}.baji-category-card--tshirt:hover .baji-category-card__image{transform:none!important}.baji-category-card--skirt .baji-category-card__image{object-fit:cover!important;object-position:center!important;transform:none!important}.baji-category-card--skirt:hover .baji-category-card__image{transform:none!important}.baji-category-card--skirt .baji-category-card__shade,.baji-category-card--skirt .baji-category-card__content{display:none!important}.baji-category-card--set .baji-category-card__image{object-fit:cover!important;object-position:center!important;transform:none!important}.baji-category-card--set:hover .baji-category-card__image{transform:none!important}.baji-category-card--set .baji-category-card__shade,.baji-category-card--set .baji-category-card__content{display:none!important}.baji-category-card--pants .baji-category-card__image{display:block!important;position:absolute!important;inset:0!important;width:100%!important;height:100%!important;object-fit:cover!important;object-position:center!important;transform:none!important}.baji-category-card--pants:hover .baji-category-card__image{transform:none!important}.baji-category-card--pants .baji-category-card__shade,.baji-category-card--pants .baji-category-card__content,.baji-category-card--blouse .baji-category-card__shade,.baji-category-card--blouse .baji-category-card__content{display:none!important}.baji-category-card--blouse .baji-category-card__image{display:block!important;position:absolute!important;inset:0!important;width:100%!important;height:100%!important;object-fit:cover!important;object-position:center!important;transform:none!important}.baji-category-card__shade{position:absolute;inset:0;background:linear-gradient(90deg,rgba(31,20,18,.56) 0%,rgba(31,20,18,.27) 48%,rgba(31,20,18,.03) 100%);z-index:1}.baji-category-card__content{position:absolute;z-index:2;inset:0;display:flex;align-items:center;justify-content:space-between;gap:8px;padding:13px 14px;color:#fff}.baji-category-card__name{font-size:16px;font-weight:900;line-height:1.35;text-shadow:0 1px 5px rgba(0,0,0,.22)}.baji-category-card__arrow{width:27px;height:27px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.94);color:#8f3f55;font-size:11px;box-shadow:0 2px 8px rgba(0,0,0,.12);flex:0 0 auto}.baji-category-card:last-child:nth-child(odd){grid-column:auto;aspect-ratio:3.8/1}@media(min-width:768px){.baji-category-showcase{padding:30px 0 38px}.baji-category-showcase__head{margin-bottom:20px}.baji-category-showcase__title{font-size:25px}.baji-category-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.baji-category-card{border-radius:20px;aspect-ratio:3.2/1}.baji-category-card:last-child:nth-child(odd){grid-column:auto;aspect-ratio:3.2/1}.baji-category-card__content{padding:18px 20px}.baji-category-card__name{font-size:20px}.baji-category-card__arrow{width:34px;height:34px;font-size:13px}}
@media(max-width:767px){.baji-category-showcase .baji-category-grid{display:grid!important;grid-template-columns:minmax(0,1fr)!important;gap:12px!important}.baji-category-showcase .baji-category-card,.baji-category-showcase .baji-category-card:last-child:nth-child(odd){grid-column:1/-1!important;width:100%!important;max-width:none!important;aspect-ratio:3.8/1!important}.baji-category-showcase .baji-category-card__image{width:100%!important;height:100%!important;object-fit:cover!important}.baji-category-showcase .baji-category-card--set,.baji-category-showcase .baji-category-card--blouse{aspect-ratio:969/155!important}.baji-category-showcase .baji-category-card--manto{aspect-ratio:969/155!important}.baji-category-showcase .baji-category-card--barooni{aspect-ratio:969/155!important;height:auto!important;min-height:0!important;max-height:none!important}.baji-category-showcase .baji-category-card--barooni{aspect-ratio:969/155!important;overflow:hidden!important;background:#f3e4da!important}.baji-category-showcase .baji-category-card--barooni .baji-category-card__image{display:block!important;position:absolute!important;inset:0!important;width:100%!important;height:100%!important;max-width:none!important;object-fit:cover!important;object-position:center!important;transform:none!important;margin:0!important;padding:0!important;border:0!important}.baji-category-showcase .baji-category-card--barooni:hover .baji-category-card__image{transform:none!important}.baji-category-showcase .baji-category-card--barooni .baji-category-card__shade{background:linear-gradient(270deg,rgba(31,20,18,.45) 0%,rgba(31,20,18,.16) 42%,rgba(31,20,18,0) 78%)!important}.baji-category-showcase .baji-category-card--barooni .baji-category-card__content{justify-content:flex-end!important;gap:10px!important;direction:rtl!important}.baji-category-showcase .baji-category-card--barooni .baji-category-card__content:after{content:'›';width:27px;height:27px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#7b001b;color:#fff;font-size:22px;font-weight:700;line-height:1;box-shadow:0 2px 8px rgba(0,0,0,.12);flex:0 0 auto}.baji-category-showcase .baji-category-card--crop{aspect-ratio:969/152!important}.baji-category-showcase .baji-category-card--tshirt{aspect-ratio:3.8/1!important}.baji-category-showcase .baji-category-card--set .baji-category-card__image{object-fit:cover!important;object-position:center!important;transform:none!important}.baji-category-showcase .baji-category-card--set .baji-category-card__shade,.baji-category-showcase .baji-category-card--set .baji-category-card__content{display:none!important}}

/* 2026-10-26: Category image fix — crop without distortion on desktop.
 * Wide artwork is kept at its designed ratio on mobile; desktop crops its
 * image rather than stretching it to fill 1.75:1 category tiles.
 */
@media (min-width:768px) {
  .baji-front-page .baji-category-showcase .baji-category-card .baji-category-card__image {
    object-fit:cover!important;
    object-position:center!important;
    transform:none!important;
  }
  .baji-front-page .baji-category-showcase .baji-category-card--overall .baji-category-card__image,
  .baji-front-page .baji-category-showcase .baji-category-card--overshirt .baji-category-card__image,
  .baji-front-page .baji-category-showcase .baji-category-card--set .baji-category-card__image,
  .baji-front-page .baji-category-showcase .baji-category-card--pants .baji-category-card__image,
  .baji-front-page .baji-category-showcase .baji-category-card--blouse .baji-category-card__image,
  .baji-front-page .baji-category-showcase .baji-category-card--skirt .baji-category-card__image,
  .baji-front-page .baji-category-showcase .baji-category-card--manto .baji-category-card__image,
  .baji-front-page .baji-category-showcase .baji-category-card--tshirt .baji-category-card__image,
  .baji-front-page .baji-category-showcase .baji-category-card--crop .baji-category-card__image {
    object-position:35% center!important;
  }
  .baji-front-page .baji-category-showcase .baji-category-card .baji-category-card__shade {
    display:block!important;
    background:linear-gradient(270deg,rgba(31,20,18,.65) 0%,rgba(31,20,18,.30) 44%,rgba(31,20,18,0) 82%)!important;
  }
  .baji-front-page .baji-category-showcase .baji-category-card .baji-category-card__content {
    display:flex!important;
    justify-content:flex-start!important;
    padding:14px 16px!important;
    text-align:right!important;
  }
}
@media (max-width:767px) {
  .baji-category-showcase .baji-category-card--crop .baji-category-card__shade,
  .baji-category-showcase .baji-category-card--crop .baji-category-card__content {display:none!important;}
}

</style>
<div class="max-w-[1400px] mx-auto px-4 md:px-8">
<div class="baji-category-showcase__head"><h2 id="baji-category-title" class="baji-category-showcase__title"><?php esc_html_e('دسته‌بندی محصولات','bajistyle'); ?></h2><span class="baji-category-showcase__hint"><?php esc_html_e('سریع‌تر انتخاب کن','bajistyle'); ?></span></div>
<div class="baji-category-grid" role="list">
<?php foreach($categories as $category):
$thumbnail_id=get_term_meta($category->term_id,'thumbnail_id',true);
$image_url=$thumbnail_id?wp_get_attachment_image_url($thumbnail_id,'large'):wc_placeholder_img_src('woocommerce_thumbnail');
$is_manto=(21===(int)$category->term_id || 'مانتو'===$category->name);
$is_overshirt=(18===(int)$category->term_id || 'اورشرت'===$category->name);
$is_overall=(23===(int)$category->term_id || 'اورال'===$category->name);
$is_skirt=(19===(int)$category->term_id || 'دامن'===$category->name);
$is_set=(22===(int)$category->term_id || 'سِت'===$category->name || 'ست'===$category->name);
$is_pants=(20===(int)$category->term_id || 'شلوار'===$category->name);
$is_blouse=(17===(int)$category->term_id || 'شومیز'===$category->name);
$is_crop=(27===(int)$category->term_id || 'کراپ'===$category->name);
$is_tshirt=(107===(int)$category->term_id || 'tshirt'===$category->slug || 'تیشرت'===$category->name);
$is_barooni=(333===(int)$category->term_id || 'barooni'===$category->slug || 'بارونی'===$category->name);
if(107===(int)$category->term_id || 'tshirt'===$category->slug || 'تیشرت'===$category->name){$image_url='https://bajistyle.ir/wp-content/uploads/2026/09/baji-category-tshirt.png?v=2645';}
if(27===(int)$category->term_id || 'کراپ'===$category->name){$image_url='https://bajistyle.ir/wp-content/uploads/2026/09/baji-category-crop-1.png?v=2648';}
if($is_skirt){$image_url='https://bajistyle.ir/wp-content/uploads/2026/09/baji-category-skirt-exact-reference.png?v=2734';}
if(23===(int)$category->term_id || 'اورال'===$category->name){$image_url='https://bajistyle.ir/wp-content/uploads/2026/09/baji-category-overall-exact-reference-v2-1.png?v=2733';}
if($is_set){$image_url='https://bajistyle.ir/wp-content/uploads/2026/09/baji-set-reference-exact-final.png?v=2742';}
if($is_pants){$image_url='https://bajistyle.ir/wp-content/uploads/2026/09/baji-pants-reference-exact-site.png?v=2749';}
if($is_manto){$image_url='https://bajistyle.ir/wp-content/uploads/2026/09/baji-manto-photo-final-cropped.png?v=2727-correct';}
if($is_barooni){$image_url='https://bajistyle.ir/wp-content/uploads/2026/09/baji-category-barooni-clean-v2.webp?v=3318';}
$category_link=get_term_link($category);if(is_wp_error($category_link)){continue;}
?>
<a href="<?php echo esc_url($category_link); ?>" class="baji-category-card<?php echo $is_manto?' baji-category-card--manto':''; ?><?php echo $is_overshirt?' baji-category-card--overshirt':''; ?><?php echo $is_overall?' baji-category-card--overall':''; ?><?php echo $is_skirt?' baji-category-card--skirt':''; ?><?php echo $is_set?' baji-category-card--set':''; ?><?php echo $is_pants?' baji-category-card--pants':''; ?><?php echo $is_blouse?' baji-category-card--blouse':''; ?><?php echo $is_crop?' baji-category-card--crop':''; ?><?php echo $is_tshirt?' baji-category-card--tshirt':''; ?><?php echo $is_barooni?' baji-category-card--barooni':''; ?>"<?php if($is_barooni): ?><?php endif; ?> role="listitem" aria-label="<?php echo esc_attr(sprintf(__('مشاهده دسته %s','bajistyle'),$category->name)); ?>">
<?php if($is_tshirt): ?>
<img class="baji-category-card__image" style="position:absolute!important;inset:0!important;width:100%!important;height:100%!important;object-fit:cover!important;object-position:center!important;transform:none!important;border-radius:inherit!important" src="https://bajistyle.ir/wp-content/uploads/2026/09/baji-category-tshirt.png?v=2645" alt="تیشرت" loading="eager" decoding="sync">
<?php elseif($is_manto): ?>
<img class="baji-category-card__image" style="position:absolute!important;inset:0!important;width:100%!important;height:100%!important;object-fit:cover!important;object-position:center!important;transform:none!important;border-radius:inherit!important" src="https://bajistyle.ir/wp-content/uploads/2026/09/baji-category-manto-full-reference-v2.png?v=2699" alt="مانتو" loading="eager" decoding="sync">
<?php elseif($is_pants): ?>
<img class="baji-category-card__image" style="position:absolute!important;inset:0!important;width:100%!important;height:100%!important;object-fit:cover!important;object-position:center!important;transform:none!important" src="https://bajistyle.ir/wp-content/uploads/2026/09/baji-pants-reference-exact-site.png?v=2749-final-2" alt="شلوار" loading="eager" decoding="sync">
<?php elseif($is_blouse): ?>
<img class="baji-category-card__image" style="position:absolute!important;inset:0!important;width:100%!important;height:100%!important;object-fit:cover!important;object-position:center!important;transform:none!important;border-radius:inherit!important" src="https://bajistyle.ir/wp-content/uploads/2026/09/baji-blouse-reference-exact-site.png?v=2750-sizefix1" alt="شومیز" loading="eager" decoding="sync">
<?php elseif($is_crop): ?>
<img class="baji-category-card__image" style="position:absolute!important;inset:0!important;width:100%!important;height:100%!important;object-fit:cover!important;object-position:center!important;transform:none!important;border-radius:inherit!important" src="https://bajistyle.ir/wp-content/uploads/2026/09/baji-crop-reference-exact-site.png?v=2754" alt="کراپ" loading="eager" decoding="sync">
<?php else: ?>
<img class="baji-category-card__image" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($category->name); ?>" loading="lazy" decoding="async">
<?php endif; ?>
<span class="baji-category-card__shade" aria-hidden="true"></span>
<span class="baji-category-card__content"><strong class="baji-category-card__name"><?php echo esc_html($category->name); ?></strong></span>
</a>
<?php endforeach; ?>
</div></div></section>

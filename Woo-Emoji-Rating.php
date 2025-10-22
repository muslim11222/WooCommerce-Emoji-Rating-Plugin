<?php 



/**
 * Plugin Name: Woo Emoji Rating
 * Description: Add emoji ratings to WooCommerce products.
 * Version: 1.0.0
 * Author: Muslim khan
 * Text Domain: woo-emoji-rating
 */

 if( !defined( 'ABSPATH' ) ) {
     exit;
 }

 class Woo_Emoji_Ratting{

     public function __construct() {
          add_action('woocommerce_after_shop_loop_item_title', array($this, 'display_emoji_rating'), 15);
          add_action( 'woocommerce_single_product_summary', array( $this,'display_emoji_rating'),35 );
     }

     private function get_emoji($rating) {
          $rating = round($rating);
          switch($rating) {
               case 1:
                    return '😞'; // Very Dissatisfie
                    case 2:
                    return '😕'; // Dissatisfied
               case 3:
                    return '😐'; // Neutral
               case 4:
                    return '😊'; // Satisfied
               case 5:
                    return '😍'; // Very Satisfied
               default:
                    return 'age review dao';
          }
     }
     /**
      * display_emoji_rating
      */

     public function display_emoji_rating() {
          global $product;
          if(!($product instanceof WC_Product)) return;
          $avg = $product->get_average_rating();
          if(!$avg) return;

          $emoji = $this->get_emoji($avg);
          echo '<div class="woo-emoji-rating" style="font-size: 70px;">' . esc_html($emoji) . '</div>';
     }
 }

 new Woo_Emoji_Ratting();

?>
<?php

namespace Drupal\mini_store\Controller; //namespace allows other files to use this file

use Drupal\Core\Controller\ControllerBase; //import the Drupal ControllerBase class 

class ProductController extends ControllerBase {

    public function listProducts(): array {

        //Step 1: find the IDs of the products
        /* the -> syntax is called method chaining, the methods will be called on the object
            returned by entityQuery()
        */
        $productIds = \Drupal::entityQuery('node')
            ->condition('type', 'product')
            ->accessCheck(TRUE)
            ->execute();
        
        //Step 2: use the product IDs to load the actual products
        $products = \Drupal::entityTypeManager()
            ->getStorage('node')
            ->loadMultiple($productIds);
        
        //Step 3: build an array
        $productData = []; //associative arrays hold key,value pairs, use => syntax

        // Will use with Drupal hooks to create HTML 
        $productTemplate = []; 

        
        foreach ($products as $product){
            $productData[]= [
                'title' => $product->label(),
                'price' => $product->get('field_price')->value,
                'stock' => $product->get('field_stock')->value,
                'id' => $product->id(),
            ];
        }

        //Transform the productData into a render arrays (one for each product)
        //#type tells drupal to use twigs inline_template
        //#template defines how the HTML should be structured
        //context supplies data to the template

        //this uses the custom theme hook product_card
        foreach ($productData as $product){
            $productTemplate[] = [
                '#theme' => 'product_card',
                '#id' => $product['id'],
                '#title' => $product['title'],
                '#price' => $product['price'],
                '#stock' => $product['stock'],
            ];
        }
    
        return [
            '#theme' => 'item_list',
            '#items' => $productTemplate,
        ];
    }

}
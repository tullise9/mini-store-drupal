<?php

namespace Drupal\mini_store\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

class ProductUpdateForm extends FormBase {

    public function getFormId() {
        return 'mini_store_product_update';
    }

    /* 
    Define form elements here with render arrays to tell Drupal for they should be displayed
    $form[] - An array containing the form's structure and elements
    $form_state[] - an object containing information about the form's current state, 
        including submitted values. 
    */
    
    public function buildForm(array $form, FormStateInterface $form_state) {
        
        $form['price'] = [
            '#type' => 'number',
            '#title' => 'Product Price',
            '#required' => TRUE,
            '#min' => 0,
            '#step' => 0.01,
        ];

        $form['stock'] = [
            '#type' => 'number',
            '#title' => 'Product Stock',
            '#required' => TRUE,
            '#min' => 0,
            '#step' => 1,
        ];

        $form['submit'] = [
            '#type' => 'submit',
            '#value' => 'Update Product', //for a submit button use #value instead of #title
        ];

        return $form;
    }

    /*
    Drupal automatically calls submitForm after the form passes validation 
    $form is passed by reference using an &
    use the $form_state object to access form values
    */

    public function submitForm(array &$form, FormStateInterface $form_state) {
        // Process submitted data.

        $price = $form_state->getValue('price');
        $stock = $form_state->getValue('stock');

        //messenger() returns a messenger service object
        $this->messenger()->addStatus("Price: $price \nStock: $stock");
    }
}
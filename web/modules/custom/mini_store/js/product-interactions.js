console.log("Product interactions JS loaded!");

(function (Drupal, once) {
    //regsiter the custom behavior
    Drupal.behaviors.productInteractions = {
        //attach() = function drupal calls when attaching behaviors
        //context = the part of the document drupal is processing
        attach(context) {
            once("cart-buttons", ".add-to-cart", context) //format: ("unique-identifier", ".class-selector", drupal context)
                .forEach((button)=> {
                    button.addEventListener("click", () => {
                        button.textContent = "Added!"
                        const button_id = button.dataset.productId
                        console.log(button_id)
                    })
            })
        }
    };
})(Drupal, once);
export default {
    beforeMount(el, binding) {
        // The function to be called when clicking outside
        const clickOutsideHandler = (event) => {
            if (!el.contains(event.target)) {
                binding.value(); // Call the method passed in the directive
            }
        };

        // Attach the event listener to the document
        document.addEventListener("click", clickOutsideHandler);

        // Save the handler to the element to remove it later
        el.__clickOutsideHandler__ = clickOutsideHandler;
    },

    unmounted(el) {
        // Remove the event listener when the element is destroyed
        document.removeEventListener(
            "click",
            el.__clickOutsideHandler__
        );
        delete el.__clickOutsideHandler__;
    },
};
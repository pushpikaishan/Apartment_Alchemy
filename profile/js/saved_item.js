document.addEventListener('DOMContentLoaded', function () {
    const removeButtons = document.querySelectorAll('.remove-btn');
    
    removeButtons.forEach(button => {
        button.addEventListener('click', function () {
            const savedItem = this.closest('.saved-item');
            savedItem.remove(); // Remove the saved item from the list
        });
    });
    // You can add more dynamic behavior here, such as fetching saved items from a server or local storage.
});

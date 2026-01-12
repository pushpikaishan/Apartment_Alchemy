document.addEventListener('DOMContentLoaded', function () {
    const faqQuestions = document.querySelectorAll('.question');

    faqQuestions.forEach(question => {
        question.addEventListener('click', function () {
            const answer = this.nextElementSibling;

            if (answer.style.display === 'block') {
                answer.style.display = 'none';
            } else {
                answer.style.display = 'block';
            }
        });
    });
});



/*
//search item...........
function searchItems() {
    // Get the input value
    let input = document.getElementById('searchInput').value.toLowerCase();

    // Get the list of question elements
    let items = document.querySelectorAll('.question'); // Select all elements with class 'question'

    // Loop through all list items and hide those that don't match the search query
    items.forEach(function(item) {
        let questionText = item.textContent || item.innerText;

        // If the item matches the search query, display it. Otherwise, hide it.
        if (questionText.toLowerCase().indexOf(input) > -1) {
            item.parentElement.style.display = ''; // Show parent item (i.e., the FAQ item)
        } else {
            item.parentElement.style.display = 'none'; // Hide parent item
        }
    });
}*/

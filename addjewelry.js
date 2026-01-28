$(document).ready(function () {
    // Add a new item to the database
    $('#addJewelryForm').on('submit', function (event) {
        event.preventDefault(); // Prevent the default form submission

        // Collect form data
        const description = $('#description').val().trim();
        const price = $('#price').val().trim();
        const stock = $('#stock').val().trim();
        const color = $('#color').val().trim();
        const type = $('#type').val();
        const imageurl = $('#imageurl').val().trim();

        // Validation
        if (!description || !price || !stock || !color || !type || !imageurl) {
            alert('Please fill out all fields.');
            return;
        }

        // AJAX request to add the item
        $.ajax({
            url: 'addjewelry.php', // Backend script for adding to the database
            type: 'POST',
            data: {
                description: description,
                price: price,
                stock: stock,
                color: color,
                type: type,
                imageurl: imageurl,
            },
            success: function (response) {
                alert('Jewelry item added successfully!');
                $('#addJewelryForm')[0].reset(); // Clear the form
            },
            error: function (xhr, status, error) {
                alert('Error: Unable to add the jewelry item.');
                console.error(error); // Log the error for debugging
            }
        });
    });
});


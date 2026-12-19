var colorBoxes = document.querySelectorAll('.color-box');
var selectedColorInput = document.getElementById('selectedColor');

colorBoxes.forEach(colorBox => {
    colorBox.addEventListener('click', function() {
        var pickedColor = this.getAttribute('data-color');
        selectedColorInput.value = pickedColor;

        colorBoxes.forEach(box => {
            box.classList.remove('selected-color-box');
        });

        this.classList.add('selected-color-box');
    });
});
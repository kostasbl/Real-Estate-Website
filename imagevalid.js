var lengthTester = true;
var error = '';
var captionTester = true;
var typeTester = true;
var sizeTester = true;

function checkLength(files) {
    if (files.length === 0) {
        lengthTester = false;
    }
}

function checkType(filename) {
    var allowedExtension = "jpg";
    var fileExtension = filename.split('.').pop().toLowerCase();
    if (allowedExtension !== fileExtension) {
        typeTester = false;
    }
}

function findSize(file) {
    if (file.size > 500 * 1024) {
        sizeTester = false;
    }
}

function checkCaption(caption) {
    if (caption.trim() === '') {
        captionTester = false;
    }
}

function imageValid() {
    var result = true;
    const fileInput = document.getElementById('image');
    const files = fileInput.files;
    const caption = document.getElementById('caption').value;

    
    lengthTester = true;
    captionTester = true;
    typeTester = true;
    sizeTester = true;

    
    checkLength(files);
    if (!lengthTester) {
        error += 'Please select at least one image to upload.\n\n';
        result = false;
    }

    
    checkCaption(caption);
    if (!captionTester) {
        error += 'You should enter a caption that describes your image.\n\n';
        result = false;
    }

    
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        checkType(file.name);
        findSize(file);
    }

    
    if (!typeTester) {
        error += 'Every image should be a .jpg file!\n\n';
        result = false;
    }

    
    if (!sizeTester) {
        error += 'Every image should not exceed 500 KB in size.\n\n';
        result = false;
    }

    if (!result) {
        alert(error);
        error = ''; 
    }
    return result;
}

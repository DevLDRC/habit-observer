setTimeout(function() {
    const toastMessage = document.querySelector('#toast');
    if (toastMessage) {
        toastMessage.remove();
    }
}, 3500);
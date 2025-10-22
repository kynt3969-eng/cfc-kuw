document.getElementById('userForm').addEventListener('submit', function(e){
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);

    fetch('save.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        const status = document.getElementById('status');
        if(data.ok){
            status.textContent = data.message;
            status.style.color = 'green';
            form.reset();
        } else {
            status.textContent = data.message;
            status.style.color = 'red';
        }
    })
    .catch(err => {
        const status = document.getElementById('status');
        status.textContent = 'حدث خطأ في الإرسال';
        status.style.color = 'red';
        console.error(err);
    });
});

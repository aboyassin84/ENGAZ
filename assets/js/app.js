






// استعادة اللون المحفوظ عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function () {
    const savedColor = localStorage.getItem('background-color');
    if (savedColor) {
        document.body.style.backgroundColor = savedColor;
    }
});

$(document).ready(function () {
    $('.DataTable').DataTable({
       
        language: {
            url: "{{ asset('assets/js/Arabic.json') }}"
        },
        responsive: true,
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        lengthChange: true,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "الكل"]],
        pageLength: 10
    });
});


document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-category').forEach(button => {
        button.addEventListener('click', function () {
            let categoryId = this.getAttribute('data-id');

            Swal.fire({
                title: "هل أنت متأكد من الحذف؟",
                text: "لن يمكنك التراجع عن هذا!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "نعم، احذف!",
                cancelButtonText: "إلغاء"
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = document.createElement('form');
                    form.method = "POST";
                    form.action = `/categories/${categoryId}`;
                    form.innerHTML = `
                            @csrf
                            @method('DELETE')
                        `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });
});


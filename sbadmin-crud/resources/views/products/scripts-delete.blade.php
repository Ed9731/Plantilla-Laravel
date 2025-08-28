<script>
$(function () {
  $('.btn-delete').on('click', function (e) {
    e.preventDefault();
    const $form = $(this).closest('form');
    Swal.fire({
      title: '¿Eliminar producto?',
      text: 'Esta acción no se puede deshacer.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Sí, eliminar',
      cancelButtonText: 'Cancelar',
      reverseButtons: true
    }).then((result) => {
      if (result.isConfirmed) {
        $form.submit();
      }
    });
  });
  @if(session('success'))
    Swal.fire({
      icon: 'success',
      title: 'Hecho',
      text: @json(session('success')),
      timer: 1600,
      showConfirmButton: false
    });
  @endif
});
</script>

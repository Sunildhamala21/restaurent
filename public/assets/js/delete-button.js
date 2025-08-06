  function confirmation(event) {
    event.preventDefault(); 
    var urlToRedirect = event.currentTarget.getAttribute('href');

    console.log(urlToRedirect);

    Swal.fire({
      title: 'Are you sure to delete this?',
      text: "You won't be able to revert this delete",
      icon: 'warning', // Changed from 'success' to 'warning' for a delete action
      showCancelButton: true, // Show Cancel button
      confirmButtonText: 'Delete',
      cancelButtonText: 'Cancel',
      confirmButtonColor: '#3085d6', // Custom color for confirm button
      cancelButtonColor: '#d33', // Custom color for cancel button
      // Center buttons by default, but can override with customClass if needed
      customClass: {
        confirmButton: 'btn btn-primary',
        cancelButton: 'btn btn-secondary'
      }
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = urlToRedirect;
      }
    });
  }

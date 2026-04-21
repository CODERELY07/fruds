<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title><?= isset($title) ? $title : 'Dashboard | Fruds' ?></title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet" >
</head>
<body class="bg-gray-50 text-gray-900 font-sans">
    <?= $content ?>
</body>
<script>
    function openModal(modalId, repairId = null) {
        document.getElementById(modalId).classList.remove('hidden');
        if (repairId !== null) {
           
            // Fetch repair details via AJAX and populate the modal
            fetch(`<?= BASE_URL ?>/api/repairs/${repairId}`)
                .then(response => {
                    console.log('Fetch response:', response); 
                return response.json()
                })
                .then(data => { 
                  if (modalId === 'editModal' && repairId) {
                        document.querySelector('#editModal input[name="id"]').value = data.id;
                        document.querySelector('#editModal input[name="customer_name"]').value = data.customer_name;
                        document.querySelector('#editModal input[name="phone_number"]').value = data.phone_number;
                        document.querySelector('#editModal input[name="device_type"]').value = data.device_type;
                        document.querySelector('#editModal input[name="device_model"]').value = data.device_model;
                        document.querySelector('#editModal textarea[name="prob_description"]').value = data.prob_description;
                        document.querySelector('#editModal select[name="status"]').value = data.status;
                    } else if (modalId === 'deleteModal' && repairId){
                        document.querySelector('#deleteModal input[name="id"]').value = data.id;
                    } else if (modalId === 'viewModal' && repairId) {
                        document.querySelector('#view_tracking_id').textContent = data.tracking_id;
                        document.querySelector('#view_customer').textContent = data.customer_name;
                        document.querySelector('#view_phone').textContent = data.phone_number;
                        document.querySelector('#view_qr_code').textContent = data.qr_code;
                        document.querySelector('#view_device').textContent = data.device_type + ' (' + data.device_model + ')';
                        document.querySelector('#view_status').textContent = data.status;
                        document.querySelector('#view_description').textContent = data.prob_description;
                        document.querySelector('#view_created_at').textContent = data.created_at;
                    }else{
                        document.getElementById(modalId).classList.remove('hidden');
                    }
                })
                .catch(error => console.error('Error fetching repair details:', error));
        }
    }
    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }
    // Initialize Lucide icons
    lucide.createIcons();
</script>
</html>
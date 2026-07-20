document.addEventListener('DOMContentLoaded', function() {
    console.log('Task Manager Engine Loaded... 🚀');

    // دالة تحديث ستايل الصف على حساب الحالة (ضرب الخط والشفافية)
    function updateRowStyle(el) {
        const row = el.closest('tr');
        if (row) {
            if (el.value === 'completed') {
                row.style.opacity = '0.6';
                row.style.textDecoration = 'line-through';
            } else {
                row.style.opacity = '1';
                row.style.textDecoration = 'none';
            }
        }
    }

    // تطبيق الستايل على الأسطر عند تحميل الصفحة أول مرة
    document.querySelectorAll('.status-select').forEach(select => {
        updateRowStyle(select);
    });

    // 1. دالة جلب الإحصائيات عبر AJAX
    function loadStats() {
        const totalEl = document.getElementById('stat-total');
        if (!totalEl) return; 

        fetch('api/get_stats.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('stat-total').textContent = data.stats.total;
                    document.getElementById('stat-new').textContent = data.stats.new;
                    document.getElementById('stat-in-progress').textContent = data.stats.in_progress;
                    document.getElementById('stat-completed').textContent = data.stats.completed;
                    document.getElementById('stat-late').textContent = data.stats.late;
                    document.getElementById('stat-percentage-text').textContent = data.stats.percentage;
                    
                    // 🔥 الزيادة الجديدة: ربط الكارد ديال مهام اليوم مع الـ AJAX
                    const todayEl = document.getElementById('stat-today-tasks');
                    if (todayEl) todayEl.textContent = data.stats.today;
                }
            })
            .catch(error => console.error('Error fetching stats:', error));
    }

    loadStats();

    // 2. تحديث الحالة مباشرة عبر AJAX عند التغيير
    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', function() {
            const taskId = this.getAttribute('data-task-id');
            const newStatus = this.value;

            updateRowStyle(this); // تحديث الستايل بصرياً فوراً

            fetch('api/update_status.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ task_id: taskId, status: newStatus })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadStats(); // إعادة تحديث الأرقام الفوقانية
                    } else {
                        alert('Erreur: ' + data.message);
                    }
                })
                .catch(error => console.error('Fetch error:', error));
        });
    });

    // 3. البحث المطور والفلترة (العنوان + الوصف + الـ Deadline)
    const searchInput = document.getElementById('search-input');
    const filterStatus = document.getElementById('filter-status');
    const taskRows = document.querySelectorAll('.task-row');

    function filterTasks() {
        const searchText = searchInput ? searchInput.value.toLowerCase() : '';
        const selectedStatus = filterStatus ? filterStatus.value : 'all';

        taskRows.forEach(row => {
            const titleElement = row.querySelector('.task-title');
            const descElement = row.querySelector('.task-desc');
            // 🔥 الزيادة الجديدة: جلب عنصر تاريخ الانتهاء
            const deadlineElement = row.querySelector('.task-deadline'); 
            
            if (!titleElement) return;
            
            const titleText = titleElement.textContent.toLowerCase();
            const descText = descElement ? descElement.textContent.toLowerCase() : '';
            const deadlineText = deadlineElement ? deadlineElement.textContent.toLowerCase() : '';
            const currentStatus = row.querySelector('.status-select').value;

            // كيشوف واش الكلمة فالعنوان، ف الوصف، أولا ف التاريخ (Deadline)
            const matchesSearch = titleText.includes(searchText) || 
                                  descText.includes(searchText) || 
                                  deadlineText.includes(searchText);
                                  
            const matchesStatus = (selectedStatus === 'all' || currentStatus === selectedStatus);

            if (matchesSearch && matchesStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    if (searchInput) searchInput.addEventListener('input', filterTasks);
    if (filterStatus) filterStatus.addEventListener('change', filterTasks);

    // 4. تأكيد الحذف باستعمال SweetAlert2
    document.querySelectorAll('.delete-task-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault(); 
            const deleteUrl = this.getAttribute('href');

            Swal.fire({
                title: 'Êtes-vous sûr ?',
                text: "Vous ne pourrez pas annuler cette action !",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74c3c',
                cancelButtonColor: '#95a5a6',
                confirmButtonText: 'Oui, supprimer !',
                cancelButtonText: 'Annuler',
                background: '#ffffff'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = deleteUrl;
                }
            });
        });
    });
});
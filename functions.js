    const loadEmployees = async (p = 1) => {
      page.value = p;

      const params = new URLSearchParams({
        search: search.value,
        dept: deptFilter.value,
        page: page.value,
        limit: limit.value
      });

      const res = await fetch('employees.php?' + params);
      const data = await res.json();

      if (data.success) {
        employees.value = data.data;
        totalPages.value = data.totalPages;
      
        for (const employee in employees.value) {
            employees.value[employee].middle_name = employees.value[employee].middle_name == 'N/A' ? '' : employees.value[employee].middle_name;
        }
      } else {
        employees.value = [];
      }
    };

    const addEmployee = async () => {
      const fd = new FormData();
      for (const [k, v] of Object.entries(form)) fd.append(k, v);
      await fetch('create.php', { 
        method: 'POST', 
        body: fd });
    

        await loadEmployees();
        resetForm();
    };

    const deleteEmployee = async (id) => {
      if (!confirm('Delete this employee?')) return;
      await fetch('delete.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id
      });
      await loadEmployees(page.value);
    };

    const viewEmployee = async (id) => {
      const res = await fetch('fetch.php?id=' + id);
      const data = await res.json();
      if (data.success) {
        const emp = data.data;
        emp.middle_name = emp.middle_name == "N/A" ? "": emp.middle_name;
        selectedEmployee.value = emp;
        
        new bootstrap.Modal('#viewModal').show();
      }
    };

    const openEditModal = async (id) => {

      
      const res = await fetch("fetch.php?id=" + id);
      const data = await res.json();

      if (data.success) {
        const emp = data.data;

        
        noMiddleEdit.value = emp.middle_name === "N/A";
        editForm.middle_name = noMiddleEdit.value ? "N/A" : emp.middle_name;

        
        Object.assign(editForm, emp);

        
        modalInstance = new bootstrap.Modal(editModal.value);
        modalInstance.show();
      }
    };

    const updateEmployee = async () => {
      const fd = new FormData();
      for (const [k, v] of Object.entries(editForm)) fd.append(k, v);
      await fetch('update.php', { method: 'POST', body: fd });
      modalInstance.hide();
      await loadEmployees(page.value);
      resetForm();
    };

    const resetForm = () => {
      Object.assign(form, {
        id: null, 
        last_name:'', 
        first_name:'', 
        middle_name:'',
        department:'', 
        position:'', 
        mobile_number:'', 
      });
      noMiddleAdd.value = false
    };
    const resetEditForm = () => {
      Object.assign(editForm, {
        id: null,
        last_name: '',
        first_name: '',
        middle_name: '',
        department: '',
        position: '',
        mobile_number: '',
      });
      noMiddleEdit.value = false;
    };

    const nextPage = () => { if (page.value < totalPages.value) loadEmployees(page.value + 1); };
    const prevPage = () => { if (page.value > 1) loadEmployees(page.value - 1); };

    // debounce
    // watch([search, deptFilter], () => {
    //   clearTimeout(searchTimer);

    //   searchTimer = setTimeout(() => {
    //     loadEmployees(1);
    //   }, 1000);
    // });

    const checkAdd = () => {
        if(noMiddleAdd.value){
            form.middle_name = "N/A";
        } else {
            form.middle_name = "";
        }
    }

    const checkEdit = () => {
        if(noMiddleEdit.value){
            editForm.middle_name = "N/A";
        } else {
            editForm.middle_name = "";
        }
    }

    const isSelected = (id) => {
      return selectedEmployees.value.some(s => s.id === id);
    };

    const toggleSelect = (e) => {
      const index = selectedEmployees.value.findIndex(s => s.id === e.id);
      if(index > -1){
        selectedEmployees.value.splice(index, 1);
      } else{
        const fullName = `${e.last_name}, ${e.first_name} ${e.middle_name ? e.middle_name : ''}`.trim();
        selectedEmployees.value.push({
          id: e.id,
          full_name: fullName
        });
      }
    };

    const removeSelected = (id) => {
      const index = selectedEmployees.value.findIndex(s => s.id === id);
      if(index > -1) selectedEmployees.value.splice(index, 1);
    };

    const batchDelete = async () => {
      const ids = selectedEmployees.value.map(s => s.id);
      if (!confirm(`Delete ${ids.length} selected employee(s)?`)) return;
      const fd = new FormData();
      fd.append('ids', JSON.stringify(ids));
      const res = await fetch('delete_batch.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'},
        body: JSON.stringify({ ids })
      });
      const data = await res.json();
      if (data.success) {
        selectedEmployees.value = [];
        await loadEmployees(page.value);
      } else {
        alert('Error deleting selected rows');
      }
    };
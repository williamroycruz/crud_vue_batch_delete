

createApp({
  setup() {
   



    onMounted(() => loadEmployees());
    

    return {
        form, 
        editForm,
        noMiddleAdd,
        noMiddleEdit,
        employees, 
        search, 
        limit,
        deptFilter, 
        loading,
        totalPages, 
        page, 
        selectedEmployee,
        
        loadEmployees, 
        addEmployee, 
        deleteEmployee,
        viewEmployee, 
        openEditModal, 
        updateEmployee,
        nextPage, 
        prevPage, 
        resetForm,
        checkAdd,
        checkEdit,
        resetEditForm,
        selectedEmployees,
        toggleSelect,
        isSelected,
        removeSelected,
        batchDelete
    };
  }
}).mount('#app');

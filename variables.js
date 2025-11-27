const { createApp, ref, reactive, onMounted, watch } = Vue;


 const form = reactive({
        id: null,
        last_name: '', 
        first_name: '', 
        middle_name: '',
        department: '', 
        position: '', 
        mobile_number: '',
        });
    
    const editForm = reactive({
        id: null,
        last_name: '',
        first_name: '',
        middle_name: '',
        department: '',
        position: '',
        mobile_number: '',
        });

    const employees = ref([]);
    const loading = ref(false);
    const page = ref(1);
    const totalPages = ref(1);
    const search = ref('');
    const deptFilter = ref('');
    const selectedEmployee = ref(null);
    const editModal = ref(null);
    let modalInstance = null;
    const noMiddleAdd = ref(false);
    const noMiddleEdit = ref(false);
    let searchTimer = null;
    const selectedEmployees = ref([]);
    const limit = ref(5);


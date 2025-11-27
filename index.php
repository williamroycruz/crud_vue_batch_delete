<?php require_once 'connect.php'; ?>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VUE CRUD</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
  
</head>

<body class="bg-light">
<div id="app" class="container py-3">

  <!-- add employee -->
  <div class="card mb-3">
    <div class="card-header"><h4>Add Employee</h4></div>
    <div class="card-body">
      <form @submit.prevent="addEmployee">
        <div class="row">
          <div class="col-md-4 mb-2">
            <label>Last Name</label>
            <input v-model="form.last_name" type="text" class="form-control" required>
          </div>
          <div class="col-md-4 mb-2">
            <label>First Name</label>
            <input v-model="form.first_name" type="text" class="form-control" required>
          </div>
          <div class="col-md-4 mb-2">
            <label>Middle Name</label>
            <input v-model="form.middle_name" type="text" class="form-control" >
            <div class="form-check mt-1">
              <input v-model="noMiddleAdd" type="checkbox" class="form-check-input" @change="checkAdd">
              <label class="form-check-label">Check if N/A</label>
            </div>
          </div>
          <div class="col-md-4 mb-2">
            <label>Department</label>
            <select v-model="form.department" class="form-select" required>
              <option value="" disabled>Select Department</option>
              <option value="HR">HR</option>
              <option value="iHOMS">iHOMS</option>
              <option value="Finance">Finance</option>
            </select>
          </div>
          <div class="col-md-4 mb-2">
            <label>Position</label>
            <input v-model="form.position" type="text" class="form-control" required>
          </div>
          <div class="col-md-4 mb-2">
            <label>Mobile #</label>
            <input v-model="form.mobile_number" type="tel" class="form-control" pattern="[0-9]{10}" maxlength="10" required>
          </div>
        </div>
        <div class="mt-2">
          <button type="submit" class="btn btn-success"><i class="bi bi-plus-lg"></i></button>
          <button type="button" class="btn btn-danger" @click="resetForm"><i class="bi bi-arrow-clockwise"></i></button>
        </div>
      </form>
    </div>
  </div>

  <!-- search -->
  <div class="card">
    <div class="card-header">Employee List</div>
    <div class="card-body">
      <div class="d-flex gap-2 mb-2">
        <input v-model="search" @keyup.enter="loadEmployees(1)" class="form-control" placeholder="Search...">
        <select v-model="deptFilter" @change="loadEmployees(1)" class="form-select" style="max-width:200px">
          <option value="">All Depts</option>
          <option value="HR">HR</option>
          <option value="iHOMS">iHOMS</option>
          <option value="Finance">Finance</option>
        </select>
        <select v-model="limit" @change="loadEmployees(1)"  class="btn-group dropup" style="max-width:70px">
          <option value="5">5</option>
          <option value="10">10</option>
          <option value="15">15</option>
        </select>

      <button class="btn btn-danger"
              :disabled="selectedEmployees.length === 0"
              @click="batchDelete">
        Delete
      </button>

      </div>
      <!-- badge -->
       <div class="d-flex flex-row w-100 gap-2 flex-wrap">
        <span v-for="emp in selectedEmployees" :key="emp.id" class="badge text-bg-secondary ">
          {{ emp.full_name }}
          <button type="button" class="btn-close btn-close-white"
                  @click="removeSelected(emp.id)"></button>
        </span>
       </div>
        

      <table class="table table-striped">
        <thead>
          <tr>
            <th>Select</th>
            <th>Full Name</th>
            <th>Department</th>
            <th>Position</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="employees.length === 0">
            <td colspan="4" class="text-center">No Records Found</td>
          </tr>
          <tr v-for="e in employees" :key="e.id">
            <td>
              
            <input type="checkbox" 
            :checked="isSelected(e.id)"
            @change="toggleSelect(e)">

            
          
          
          
          </td> <!-- checkbox for each rows -->
            <td>{{ e.last_name }}, {{ e.first_name }} {{ e.middle_name || '' }}</td>
            <td>{{ e.department }}</td>
            <td>{{ e.position }}</td>
            <td class="text-center">
              <button class="btn btn-info btn-sm" @click="viewEmployee(e.id)"><i class="bi bi-eye"></i></button>
              <button class="btn btn-warning btn-sm" @click="openEditModal(e.id)"><i class="bi bi-pencil"></i></button>
              <button class="btn btn-danger btn-sm" @click="deleteEmployee(e.id)"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- pagination -->
      <div class="d-flex justify-content-center gap-2 mt-3">
        <button class="btn btn-secondary btn-sm" :disabled="page===1" @click="prevPage">Prev</button>
        <span>Page {{ page }} / {{ totalPages }}</span>
        <button class="btn btn-secondary btn-sm" :disabled="page===totalPages" @click="nextPage">Next</button>
      </div>

    </div>
  </div>

  <!-- view modal -->
  <div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5>Employee Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" v-if="selectedEmployee">
          <p><b>Name:</b> {{ selectedEmployee.last_name }}, {{ selectedEmployee.first_name }} {{ selectedEmployee.middle_name }}</p>
          <p><b>Department:</b> {{ selectedEmployee.department }}</p>
          <p><b>Position:</b> {{ selectedEmployee.position }}</p>
          <p><b>Mobile:</b> {{ selectedEmployee.mobile_number }}</p>
        </div>
      </div>
    </div>
  </div>

  <!-- edit modal -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true" ref="editModal">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form @submit.prevent="updateEmployee">
          <div class="modal-header">
            <h4>Edit Employee</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" @click="resetEditForm"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" v-model="editForm.id">
            <div class="mb-2">
              <label>Last Name</label>
              <input v-model="editForm.last_name" type="text" class="form-control" required/>
            </div>
            <div class="mb-2">
              <label>First Name</label>
              <input v-model="editForm.first_name" type="text" class="form-control" required/>
            </div>
            <div class="mb-2">
              <label>Middle Name</label>
              <input v-model="editForm.middle_name" type="text" class="form-control" :readonly="noMiddleEdit" />
            <div class="form-check mt-1">
              <input v-model="noMiddleEdit" type="checkbox" class="form-check-input" @change="checkEdit">
              <label class="form-check-label">Check if N/A </label>
            </div>   
              

            </div>
            <div class="mb-2">
              <label>Department</label>
              <select v-model="editForm.department" class="form-select" required>
                <option value="">Select</option>
                <option value="HR">HR</option>
                <option value="iHOMS">iHOMS</option>
                <option value="Finance">Finance</option>
              </select>
            </div>
            <div class="mb-2">
              <label>Position</label>
              <input v-model="editForm.position" type="text" class="form-control" required/>
            </div>
            <div class="mb-2">
              <label>Mobile</label>
              <input v-model="editForm.mobile_number" type="text" class="form-control" required/>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="variables.js" defer></script>
<script src="functions.js" defer></script>
<script src="return.js" defer></script>

</body>
</html>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">

            <ul class="sidebar-vertical ">

                <li>
                    <a href="{{ route('index') }}"><i class="fe fe-grid"></i><span> Dashboard</span></a>
                </li>


                @can('Product Management')
                    <li class="menu-title "><span>Product Management</span></li>
                    <li class="">

                        <a href="{{ route('brands.index') }}"
                            class="{{ Route::currentRouteName() == 'brand.index' ? 'active' : '' }}"><i
                                class="fe fe-tag"></i> <span> Brand List</span></a>
                        <a href="{{ route('categories.index') }}"
                            class="{{ Route::currentRouteName() == 'categories.index' ? 'active' : '' }}"><i
                                class="fe fe-list"></i> <span> Category List</span></a>
                        <a href="{{ route('products.index') }}"
                            class="{{ Route::currentRouteName() == 'products.index' ? 'active' : '' }}"><i
                                class="fe fe-box"></i> <span> Product List</span></a>
                    </li>
                @endcan

                @can('Sales Management')
                    <li class="menu-title "><span>Sales Management</span></li>
                    <li class="">
                        <a href="{{ route('sales.create') }}"
                            class="{{ Route::currentRouteName() == 'sales.create' ? 'active' : '' }}"><i
                                class="fe fe-shopping-cart"></i> <span> Add Sales</span></a>
                        <a href="{{ route('sales.index') }}"
                            class="{{ Route::currentRouteName() == 'sales.index' ? 'active' : '' }}"><i
                                class="fe fe-file-text"></i> <span>Sales List</span></a>
                        <a href="{{ route('warranty.check') }}"
                            class="{{ Route::currentRouteName() == 'warranty.check' ? 'active' : '' }}"><i
                                class="fe fe-shield"></i> <span class="text-nowrap">Warranty Check</span></a>
                    </li>
                @endcan

                @can('Customer Management')
                    <li class="menu-title "><span>Customer Management</span></li>
                    <li class="">
                        <a href="{{ route('customers.create') }}"
                            class="{{ Route::currentRouteName() == 'customers.create' ? 'active' : '' }}"><i
                                class="fe fe-user-plus"></i> <span> Add Customer</span></a>
                        <a href="{{ route('customers.index') }}"
                            class="{{ Route::currentRouteName() == 'customers.index' ? 'active' : '' }}"><i
                                class="fe fe-users"></i> <span>Customers List</span></a>
                    </li>
                @endcan

                @can('Vendor Management')
                    <li class="menu-title "><span>Vendor Management</span></li>
                    <li class="">
                        <a href="{{ route('vendors.create') }}"
                            class="{{ Route::currentRouteName() == 'vendors.create' ? 'active' : '' }}"><i
                                class="fe fe-user-plus"></i> <span> Add Vendor</span></a>
                        <a href="{{ route('vendors.index') }}"
                            class="{{ Route::currentRouteName() == 'vendors.index' ? 'active' : '' }}"><i
                                class="fe fe-users"></i> <span>Vendor List</span></a>
                    </li>
                @endcan

                @can('Purchase Management')
                    <li class="menu-title "><span>Purchase Management</span></li>
                    <li class="">

                        <a href="{{ route('purchase.create') }}"
                            class="{{ Route::currentRouteName() == 'purchase.create' ? 'active' : '' }}"><i
                                class="fe fe-shopping-bag"></i> <span>Make Purchase</span></a>
                        <a href="{{ route('purchase.index') }}"
                            class="{{ Route::currentRouteName() == 'purchase.index' ? 'active' : '' }}"><i
                                class="fe fe-clipboard"></i> <span> Purchase List</span></a>
                    </li>
                @endcan

                @can('Company Management')
                    <li class="menu-title "><span>Company Management</span></li>
                    <li class="">
                        <a href="{{ route('company-details.index') }}"
                            class="{{ Route::currentRouteName() == 'company-details.index' ? 'active' : '' }}"><i
                                class="fe fe-briefcase"></i> <span> Company Details</span></a>
                    </li>
                @endcan

                @can('Payment Management')
                    <li class="menu-title"><span>Payment Management</span></li>
                    <li>
                        <a href="{{ route('due-payments.index') }}"
                            class="{{ Route::currentRouteName() == '' ? 'active' : '' }}"><i class="fe fe-credit-card"></i>
                            <span>Due Payment</span></a>
                    </li>

                    <li>
                        <a href="{{ route('bills.index') }}"
                            class="{{ Route::currentRouteName() == '' ? 'active' : '' }}"><i class="fe fe-file-text"></i>
                            <span>Bill Generate</span></a>
                    </li>
                    <li>
                        <a href="{{ route('challans.index') }}"
                            class="{{ Route::currentRouteName() == '' ? 'active' : '' }}"><i class="fe fe-truck"></i>
                            <span>Challan Generate</span></a>
                    </li>
                    <li>
                        <a href="{{ route('quotations.index') }}"
                            class="{{ Route::currentRouteName() == '' ? 'active' : '' }}"><i class="fe fe-edit-3"></i>
                            <span>Quotation Generate</span></a>
                    </li>
                @endcan

                @can('Inventory Management')
                    <li class="menu-title "><span>Inventory Management</span></li>
                    <li class="">
                        <a href="{{ route('inventory.index') }}"
                            class="{{ Route::currentRouteName() == 'inventory.index' ? 'active' : '' }}"><i
                                class="fe fe-package"></i> <span> Inventory List</span></a>
                        <a href="{{ route('inventory-items.index') }}"
                            class="{{ Route::currentRouteName() == 'inventory-items.index' ? 'active' : '' }}"><i
                                class="fe fe-layers"></i> <span> Inventory Items List</span></a>
                    </li>
                @endcan

                @can('Client Management')
                    <li class="menu-title "><span>Client Management</span></li>
                    <li class="">
                        <a href="{{ route('clients.index') }}"
                            class="{{ Route::currentRouteName() == 'clients.index' ? 'active' : '' }}"><i
                                class="fe fe-users"></i> <span> Clients List</span></a>
                    </li>
                @endcan

                @can('Cost Management')
                    <li class="menu-title "><span>Cost Management</span></li>
                    <li class="">
                        <a href="{{ route('cost-categories.index') }}"
                            class="{{ Route::currentRouteName() == 'cost-categories.index' ? 'active' : '' }}"><i
                                class="fe fe-pie-chart"></i> <span> Cost-Category List</span></a>
                        <a href="{{ route('cost-categories.create') }}"
                            class="{{ Route::currentRouteName() == 'cost-categories.create' ? 'active' : '' }}"><i
                                class="fe fe-plus-square"></i> <span>Add Cost-Category</span></a>
                    </li>
                @endcan

                @can('Expense Management')
                    <li class="menu-title"><span>Expense Management</span></li>
                    <li>
                        <a href="{{ route('expense-categories.create') }}"
                            class="{{ Route::currentRouteName() == 'expense-categories.create' ? 'active' : '' }}">
                            <i class="fe fe-plus-square"></i> <span>Add Expense Category</span>
                        </a>
                        <a href="{{ route('expense-categories.index') }}"
                            class="{{ in_array(Route::currentRouteName(), ['expense-categories.index', 'expense-categories.edit']) ? 'active' : '' }}">
                            <i class="fe fe-layers"></i> <span>Expense Categories</span>
                        </a>
                        <a href="{{ route('dailyExpenses.create') }}"
                            class="{{ Route::currentRouteName() == 'dailyExpenses.create' ? 'active' : '' }}">
                            <i class="fe fe-plus-circle"></i> <span>Add Expense</span>
                        </a>
                        <a href="{{ route('dailyExpenses.index') }}"
                            class="{{ in_array(Route::currentRouteName(), ['dailyExpenses.index', 'dailyExpenses.edit']) ? 'active' : '' }}">
                            <i class="fe fe-file-text"></i> <span>Expense List</span>
                        </a>
                    </li>
                @endcan

                {{-- @can('Employee Management')
                    <li class="menu-title "><span>Employee Management</span></li>
                    <li class="">
                        <a href="{{ route('employee.tada.index') }}"
                            class="{{ Route::currentRouteName() == 'employee.tada.index' ? 'active' : '' }}"><i
                                class="fe fe-list"></i> <span>TA/DA List</span></a>
                        <a href="{{ route('employee.tada.create') }}"
                            class="{{ Route::currentRouteName() == 'employee.tada.create' ? 'active' : '' }}"><i
                                class="fe fe-package"></i> <span>Submit TA/DA</span></a>
                    </li>
                @endcan --}}

                {{-- @can('Project Management')
                    <li class="menu-title "><span>Project Management</span></li>
                    <li class="">
                        <a href="{{ route('projects.index') }}"
                            class="{{ Route::currentRouteName() == 'projects.index' ? 'active' : '' }}"><i
                                class="fe fe-list"></i> <span>Projects List</span></a>
                        <a href="{{ route('project-items.index') }}"
                            class="{{ Route::currentRouteName() == 'project-items.index' ? 'active' : '' }}">
                            <i class="fe fe-list"></i> <span>Add Projects Items</span>
                        </a>
                        <a href="{{ route('project-costs.index') }}"
                            class="{{ Route::currentRouteName() == 'project-costs.index' ? 'active' : '' }}">
                            <i class="fe fe-list"></i> <span>Projects Cost List</span>
                        </a>

                    </li>
                @endcan --}}

                @canany(['Accounts Management', 'Sales Management', 'Purchase Management', 'Expense Management'])
                    <li class="menu-title"><span>Accounts Management</span></li>
                    <li>
                        <a href="{{ route('accounts.index') }}"
                            class="{{ Route::currentRouteName() == 'accounts.index' ? 'active' : '' }}"><i
                                class="fe fe-pie-chart"></i>
                            <span>Accounts Overview</span></a>
                    </li>
                    <li>

                        <a href="{{ route('bank-details.index') }}"
                            class="{{ Route::currentRouteName() == '' ? 'active' : '' }}"><i
                                class="fe fe-credit-card"></i>
                            <span>Bank Details</span></a>

                    </li>
                @endcanany

                @can('Report Management')
                    <li class="menu-title "><span>Report Management</span></li>
                    <li class="">
                        <a href="{{ route('purchase.report') }}"
                            class="{{ Route::currentRouteName() == 'purchase.report' ? 'active' : '' }}"><i
                                class="fe fe-bar-chart-2"></i> <span> Purchase Report</span></a>
                    </li>
                    <li class="">
                        <a href="{{ route('sales.report') }}"
                            class="{{ Route::currentRouteName() == 'sales.report' ? 'active' : '' }}"><i
                                class="fe fe-trending-up"></i> <span> Sales Report</span></a>
                    </li>
                    <li class="">
                        <a href="{{ route('revenues.index') }}"
                            class="{{ Route::currentRouteName() == 'revenues.index' ? 'active' : '' }}"><i
                                class="fe fe-activity"></i> <span> Revenue Report</span></a>
                        </a>
                    </li>
                @endcan

                @can('Administration')
                    <li class="menu-title"><span>Authorization</span></li>
                    <li>
                        <a href="{{ route('permission.index') }}"
                            class="{{ Route::currentRouteName() == 'permission.index' ? 'active' : '' }}"><i
                                class="fe fe-lock"></i> <span> Permissions</span></a>
                    </li>
                    <li>
                        <a href="{{ route('role.index') }}"
                            class="{{ Route::currentRouteName() == 'role.index' ? 'active' : '' }}"><i
                                class="fe fe-shield"></i> <span> Roles</span></a>
                    </li>
                    <li>
                        <a href="{{ route('users.index') }}"
                            class="{{ Route::currentRouteName() == 'users.index' ? 'active' : '' }}"><i
                                class="fe fe-user"></i> <span> Users</span></a>
                    </li>
                @endcan
            </ul>
        </div>
    </div>
</div>
<!-- /Sidebar -->

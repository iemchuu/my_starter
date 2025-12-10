<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tabler Components Demo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- Include Tabler Icons Sprite -->
    <div style="display: none;">
        <svg xmlns="http://www.w3.org/2000/svg">
            <defs>
                <symbol id="tabler-home" viewBox="0 0 24 24">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                    <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                    <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                </symbol>
                <symbol id="tabler-user" viewBox="0 0 24 24">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                </symbol>
                <symbol id="tabler-mail" viewBox="0 0 24 24">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                    <path d="M3 7l9 6l9 -6" />
                </symbol>
                <symbol id="tabler-lock" viewBox="0 0 24 24">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z" />
                    <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                    <path d="M8 11v-4a4 4 0 1 1 8 0v4" />
                </symbol>
                <symbol id="tabler-check" viewBox="0 0 24 24">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                </symbol>
                <symbol id="tabler-alert-circle" viewBox="0 0 24 24">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                    <path d="M12 8v4" />
                    <path d="M12 16h.01" />
                </symbol>
                <symbol id="tabler-info-circle" viewBox="0 0 24 24">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                    <path d="M12 9h.01" />
                    <path d="M11 12h1v4h1" />
                </symbol>
                <symbol id="tabler-alert-triangle" viewBox="0 0 24 24">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 9v4" />
                    <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" />
                    <path d="M12 16h.01" />
                </symbol>
                <symbol id="tabler-plus" viewBox="0 0 24 24">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 5l0 14" />
                    <path d="M5 12l14 0" />
                </symbol>
            </defs>
        </svg>
    </div>

    <div class="container-xl">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">Tabler Components Demo</h2>
                        <div class="text-secondary mt-1">Showcase of reusable Laravel Blade components using Tabler UI</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <div class="row row-deck row-cards">
                    
                    <!-- Buttons Demo -->
                    <div class="col-12">
                        <x-card title="Buttons">
                            <div class="row mb-3">
                                <div class="col-auto">
                                    <x-button>Default</x-button>
                                </div>
                                <div class="col-auto">
                                    <x-button variant="secondary">Secondary</x-button>
                                </div>
                                <div class="col-auto">
                                    <x-button variant="success">Success</x-button>
                                </div>
                                <div class="col-auto">
                                    <x-button variant="warning">Warning</x-button>
                                </div>
                                <div class="col-auto">
                                    <x-button variant="danger">Danger</x-button>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-auto">
                                    <x-button outline>Outline</x-button>
                                </div>
                                <div class="col-auto">
                                    <x-button ghost>Ghost</x-button>
                                </div>
                                <div class="col-auto">
                                    <x-button pill>Pill</x-button>
                                </div>
                                <div class="col-auto">
                                    <x-button square>Square</x-button>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-auto">
                                    <x-button size="sm">Small</x-button>
                                </div>
                                <div class="col-auto">
                                    <x-button>Default</x-button>
                                </div>
                                <div class="col-auto">
                                    <x-button size="lg">Large</x-button>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-auto">
                                    <x-button icon="plus">With Icon</x-button>
                                </div>
                                <div class="col-auto">
                                    <x-button icon="check" iconPosition="end" variant="success">Icon End</x-button>
                                </div>
                                <div class="col-auto">
                                    <x-button loading>Loading</x-button>
                                </div>
                            </div>
                        </x-card>
                    </div>

                    <!-- Form Inputs Demo -->
                    <div class="col-md-6">
                        <x-card title="Form Inputs">
                            <x-input 
                                label="Full Name" 
                                placeholder="Enter your full name" 
                                required 
                            />
                            
                            <x-input 
                                type="email" 
                                label="Email Address" 
                                placeholder="Enter your email" 
                                icon="mail" 
                                required 
                            />
                            
                            <x-input 
                                type="password" 
                                label="Password" 
                                placeholder="Enter your password" 
                                icon="lock" 
                                hint="Must be at least 8 characters" 
                            />
                            
                            <x-select 
                                label="Country" 
                                placeholder="Select your country"
                                :options="[
                                    'us' => 'United States',
                                    'ca' => 'Canada',
                                    'uk' => 'United Kingdom',
                                    'de' => 'Germany',
                                    'fr' => 'France'
                                ]"
                            />
                            
                            <x-textarea 
                                label="Message" 
                                placeholder="Enter your message" 
                                rows="4" 
                                maxlength="500" 
                                showCounter 
                            />
                        </x-card>
                    </div>

                    <!-- Alerts Demo -->
                    <div class="col-md-6">
                        <x-card title="Alerts & Badges">
                            <x-alert type="success" title="Success!">
                                Your account has been created successfully.
                            </x-alert>
                            
                            <x-alert type="info" title="Information">
                                Please check your email for verification.
                            </x-alert>
                            
                            <x-alert type="warning" title="Warning">
                                Your session will expire in 5 minutes.
                            </x-alert>
                            
                            <x-alert type="danger" title="Error" dismissible>
                                Something went wrong. Please try again.
                            </x-alert>
                            
                            <div class="mt-4">
                                <h4>Badges</h4>
                                <div class="d-flex gap-2 flex-wrap">
                                    <x-badge>Default</x-badge>
                                    <x-badge variant="success">Success</x-badge>
                                    <x-badge variant="warning">Warning</x-badge>
                                    <x-badge variant="danger">Danger</x-badge>
                                    <x-badge variant="info" pill>Info Pill</x-badge>
                                    <x-badge variant="secondary" outline>Outline</x-badge>
                                </div>
                            </div>
                        </x-card>
                    </div>

                    <!-- Table Demo -->
                    <div class="col-12">
                        <x-card title="Data Table">
                            <x-table striped hover>
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>John Doe</td>
                                        <td>john@example.com</td>
                                        <td>Admin</td>
                                        <td><x-badge variant="success">Active</x-badge></td>
                                        <td>
                                            <x-button size="sm" variant="secondary">Edit</x-button>
                                            <x-button size="sm" variant="danger" outline>Delete</x-button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Jane Smith</td>
                                        <td>jane@example.com</td>
                                        <td>User</td>
                                        <td><x-badge variant="warning">Pending</x-badge></td>
                                        <td>
                                            <x-button size="sm" variant="secondary">Edit</x-button>
                                            <x-button size="sm" variant="danger" outline>Delete</x-button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Bob Johnson</td>
                                        <td>bob@example.com</td>
                                        <td>User</td>
                                        <td><x-badge variant="danger">Inactive</x-badge></td>
                                        <td>
                                            <x-button size="sm" variant="secondary">Edit</x-button>
                                            <x-button size="sm" variant="danger" outline>Delete</x-button>
                                        </td>
                                    </tr>
                                </tbody>
                            </x-table>
                        </x-card>
                    </div>

                    <!-- Toast Demo -->
                    <div class="col-md-6">
                        <x-card title="Toast Notifications">
                            <div class="mb-3">
                                <x-button onclick="showToast('success')">Show Success Toast</x-button>
                                <x-button onclick="showToast('warning')" variant="warning">Show Warning Toast</x-button>
                                <x-button onclick="showToast('danger')" variant="danger">Show Error Toast</x-button>
                            </div>
                            
                            <!-- Sample Toasts (hidden by default) -->
                            <div class="d-none">
                                <x-toast id="success-toast" title="Success" type="success" timestamp="just now">
                                    Operation completed successfully!
                                </x-toast>
                                
                                <x-toast id="warning-toast" title="Warning" type="warning" timestamp="just now">
                                    Please check your input data.
                                </x-toast>
                                
                                <x-toast id="danger-toast" title="Error" type="danger" timestamp="just now">
                                    Something went wrong. Please try again.
                                </x-toast>
                            </div>
                        </x-card>
                    </div>

                    <!-- Modal Demo -->
                    <div class="col-md-6">
                        <x-card title="Modal Dialogs">
                            <div class="mb-3">
                                <x-button data-bs-toggle="modal" data-bs-target="#simple-modal">Center Modal</x-button>
                                <x-button data-bs-toggle="modal" data-bs-target="#left-modal" variant="secondary">Left Modal</x-button>
                                <x-button data-bs-toggle="modal" data-bs-target="#right-modal" variant="info">Right Modal</x-button>
                            </div>
                            <div class="mb-3">
                                <x-button data-bs-toggle="modal" data-bs-target="#xs-modal" size="sm">XS Modal</x-button>
                                <x-button data-bs-toggle="modal" data-bs-target="#xl-modal" variant="primary">XL Modal</x-button>
                                <x-button data-bs-toggle="modal" data-bs-target="#persistent-modal" variant="warning">Persistent Modal</x-button>
                            </div>
                            <div class="mb-3">
                                <x-button data-bs-toggle="modal" data-bs-target="#danger-modal" variant="danger">Danger Modal</x-button>
                            </div>
                            
                            <!-- Center Modal -->
                            <x-modal id="simple-modal" title="Center Modal" icon="info-circle" position="center" centered>
                                This is a centered modal with an icon in the header.
                                
                                <x-slot:footer>
                                    <x-button variant="secondary" data-bs-dismiss="modal">Cancel</x-button>
                                    <x-button variant="primary">Save Changes</x-button>
                                </x-slot:footer>
                            </x-modal>
                            
                            <!-- Left Positioned Modal -->
                            <x-modal id="left-modal" title="Left Modal" icon="arrow-left" position="left">
                                This modal slides in from the left side of the screen.
                                
                                <x-slot:footer>
                                    <x-button variant="secondary" data-bs-dismiss="modal">Close</x-button>
                                </x-slot:footer>
                            </x-modal>
                            
                            <!-- Right Positioned Modal -->
                            <x-modal id="right-modal" title="Right Modal" icon="arrow-right" position="right">
                                This modal slides in from the right side of the screen.
                                
                                <x-slot:footer>
                                    <x-button variant="info" data-bs-dismiss="modal">Got it!</x-button>
                                </x-slot:footer>
                            </x-modal>
                            
                            <!-- Extra Small Modal -->
                            <x-modal id="xs-modal" title="XS Modal" icon="info-circle" size="xs">
                                This is an extra small modal for quick confirmations.
                                
                                <x-slot:footer>
                                    <x-button variant="primary" data-bs-dismiss="modal">OK</x-button>
                                </x-slot:footer>
                            </x-modal>
                            
                            <!-- Extra Large Modal -->
                            <x-modal id="xl-modal" title="Extra Large Modal" icon="maximize" size="xl">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h4>Left Column</h4>
                                        <p>This is an extra large modal with plenty of space for complex content, forms, or data tables.</p>
                                        <x-input label="Name" placeholder="Enter name" />
                                        <x-input label="Email" type="email" placeholder="Enter email" />
                                    </div>
                                    <div class="col-md-6">
                                        <h4>Right Column</h4>
                                        <p>You can organize content in multiple columns or sections.</p>
                                        <x-select label="Category" :options="['tech' => 'Technology', 'design' => 'Design', 'business' => 'Business']" />
                                        <x-textarea label="Description" rows="3" />
                                    </div>
                                </div>
                                
                                <x-slot:footer>
                                    <x-button variant="secondary" data-bs-dismiss="modal">Cancel</x-button>
                                    <x-button variant="primary">Save</x-button>
                                </x-slot:footer>
                            </x-modal>
                            
                            <!-- Persistent Modal -->
                            <x-modal id="persistent-modal" title="Important Notice" icon="alert-triangle" type="warning" persistent>
                                <div class="alert alert-warning">
                                    <strong>This is a persistent modal!</strong>
                                </div>
                                <p>This modal cannot be closed by clicking the backdrop or pressing the ESC key. You must use the close button or programmatically close it.</p>
                                <p>Try clicking outside the modal or pressing ESC - you'll see a shake animation indicating it cannot be closed.</p>
                                
                                <x-slot:footer>
                                    <x-button variant="warning" data-bs-dismiss="modal">I Understand</x-button>
                                    <x-button variant="secondary" onclick="closePersistentModal()">Close Programmatically</x-button>
                                </x-slot:footer>
                            </x-modal>
                            
                            <!-- Danger Modal -->
                            <x-modal id="danger-modal" title="Delete Item" icon="alert-triangle" type="danger" size="sm" blurIntensity="medium">
                                Are you sure you want to delete this item? This action cannot be undone.
                                
                                <x-slot:footer>
                                    <x-button variant="secondary" data-bs-dismiss="modal">Cancel</x-button>
                                    <x-button variant="danger">Delete</x-button>
                                </x-slot:footer>
                            </x-modal>
                            

                        </x-card>
                    </div>

                    <!-- Cards Demo -->
                    <div class="col-md-4">
                        <x-card title="Simple Card" subtitle="This is a subtitle">
                            This is a simple card with title and subtitle.
                        </x-card>
                    </div>

                    <div class="col-md-4">
                        <x-card title="Card with Status" status="top" statusColor="success">
                            This card has a green status indicator at the top.
                        </x-card>
                    </div>

                    <div class="col-md-4">
                        <x-card title="Card with Ribbon" ribbon="New" ribbonColor="primary">
                            This card has a ribbon in the corner.
                        </x-card>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <x-toast-container position="top-end">
        <!-- Toasts will be dynamically added here -->
    </x-toast-container>

    <script>
        function showToast(type) {
            const toastElement = document.getElementById(type + '-toast');
            if (toastElement) {
                // Clone the toast and add it to the container
                const clone = toastElement.cloneNode(true);
                clone.id = type + '-toast-' + Date.now(); // Unique ID
                clone.classList.add('show');
                
                // Add to container
                const container = document.querySelector('.toast-container');
                container.appendChild(clone);
                
                // Initialize Bootstrap toast
                const toast = new bootstrap.Toast(clone, {
                    autohide: true,
                    delay: 5000
                });
                toast.show();
                
                // Remove from DOM after hiding
                clone.addEventListener('hidden.bs.toast', function() {
                    clone.remove();
                });
            }
        }
        
        function closePersistentModal() {
            const modal = bootstrap.Modal.getInstance(document.getElementById('persistent-modal'));
            if (modal) {
                modal.hide();
            }
        }
    </script>
</body>
</html>
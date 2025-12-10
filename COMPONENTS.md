# Tabler UI Components Documentation

This document provides comprehensive usage examples for all reusable Blade components built with Tabler UI framework.

## Table of Contents

- [Button Component](#button-component)
- [Input Component](#input-component)
- [Select Component](#select-component)
- [Textarea Component](#textarea-component)
- [Badge Component](#badge-component)
- [Alert Component](#alert-component)
- [Card Component](#card-component)
- [Table Component](#table-component)
- [Modal Component](#modal-component)
- [Toast Component](#toast-component)
- [Toast Container Component](#toast-container-component)
- [Icon Component](#icon-component)

---

## Button Component

Flexible button component with multiple variants, sizes, and states.

### Basic Usage

```blade
<x-button>Default Button</x-button>
<x-button variant="primary">Primary Button</x-button>
<x-button variant="success">Success Button</x-button>
```

### Props

| Prop | Type | Default | Options | Description |
|------|------|---------|---------|-------------|
| `type` | string | `button` | `button`, `submit`, `reset` | Button type |
| `variant` | string | `primary` | `primary`, `secondary`, `success`, `warning`, `danger`, `info`, `dark`, `light` | Color variant |
| `size` | string | `` | `sm`, `lg`, `xl` | Button size |
| `outline` | boolean | `false` | `true`, `false` | Outline style |
| `ghost` | boolean | `false` | `true`, `false` | Ghost style |
| `pill` | boolean | `false` | `true`, `false` | Rounded pill shape |
| `square` | boolean | `false` | `true`, `false` | Square corners |
| `disabled` | boolean | `false` | `true`, `false` | Disabled state |
| `block` | boolean | `false` | `true`, `false` | Full width |
| `icon` | string | `null` | Icon name | Tabler icon name |
| `iconPosition` | string | `start` | `start`, `end` | Icon position |
| `href` | string | `null` | URL | Makes button a link |
| `loading` | boolean | `false` | `true`, `false` | Loading state |

### Examples

```blade
<!-- Variants -->
<x-button variant="primary">Primary</x-button>
<x-button variant="secondary">Secondary</x-button>
<x-button variant="success">Success</x-button>
<x-button variant="warning">Warning</x-button>
<x-button variant="danger">Danger</x-button>

<!-- Styles -->
<x-button outline>Outline</x-button>
<x-button ghost>Ghost</x-button>
<x-button pill>Pill</x-button>
<x-button square>Square</x-button>

<!-- Sizes -->
<x-button size="sm">Small</x-button>
<x-button>Default</x-button>
<x-button size="lg">Large</x-button>
<x-button size="xl">Extra Large</x-button>

<!-- With Icons -->
<x-button icon="plus">Add Item</x-button>
<x-button icon="check" iconPosition="end">Complete</x-button>

<!-- States -->
<x-button disabled>Disabled</x-button>
<x-button loading>Loading</x-button>
<x-button block>Full Width</x-button>

<!-- As Link -->
<x-button href="/dashboard">Go to Dashboard</x-button>
```

---

## Input Component

Form input component with validation, icons, and hints.

### Basic Usage

```blade
<x-input label="Name" placeholder="Enter your name" />
<x-input type="email" label="Email" placeholder="Enter your email" />
```

### Props

| Prop | Type | Default | Options | Description |
|------|------|---------|---------|-------------|
| `type` | string | `text` | `text`, `email`, `password`, `number`, etc. | Input type |
| `label` | string | `null` | Any string | Field label |
| `placeholder` | string | `null` | Any string | Placeholder text |
| `hint` | string | `null` | Any string | Help text |
| `error` | string | `null` | Any string | Error message |
| `icon` | string | `null` | Icon name | Tabler icon name |
| `iconPosition` | string | `start` | `start`, `end` | Icon position |
| `required` | boolean | `false` | `true`, `false` | Required field |
| `disabled` | boolean | `false` | `true`, `false` | Disabled state |
| `readonly` | boolean | `false` | `true`, `false` | Readonly state |
| `size` | string | `` | `sm`, `lg` | Input size |
| `value` | string | `null` | Any string | Default value |
| `name` | string | `null` | Any string | Input name |
| `id` | string | `null` | Any string | Input ID |

### Examples

```blade
<!-- Basic Inputs -->
<x-input label="Full Name" placeholder="Enter your full name" required />
<x-input type="email" label="Email" placeholder="user@example.com" />
<x-input type="password" label="Password" placeholder="Enter password" />

<!-- With Icons -->
<x-input label="Email" icon="mail" placeholder="user@example.com" />
<x-input label="Search" icon="search" iconPosition="end" />

<!-- With Validation -->
<x-input 
    label="Email" 
    type="email" 
    error="Please enter a valid email address" 
    value="invalid-email" 
/>

<!-- With Hints -->
<x-input 
    label="Password" 
    type="password" 
    hint="Must be at least 8 characters long" 
/>

<!-- Sizes -->
<x-input size="sm" placeholder="Small input" />
<x-input placeholder="Default input" />
<x-input size="lg" placeholder="Large input" />

<!-- States -->
<x-input disabled placeholder="Disabled input" />
<x-input readonly value="Read-only value" />
```

---

## Select Component

Dropdown select component with options and validation.

### Basic Usage

```blade
<x-select label="Country" placeholder="Select country" :options="$countries" />
```

### Props

| Prop | Type | Default | Options | Description |
|------|------|---------|---------|-------------|
| `label` | string | `null` | Any string | Field label |
| `placeholder` | string | `null` | Any string | Placeholder option |
| `hint` | string | `null` | Any string | Help text |
| `error` | string | `null` | Any string | Error message |
| `required` | boolean | `false` | `true`, `false` | Required field |
| `disabled` | boolean | `false` | `true`, `false` | Disabled state |
| `multiple` | boolean | `false` | `true`, `false` | Multiple selection |
| `size` | string | `` | `sm`, `lg` | Select size |
| `options` | array | `[]` | Key-value pairs | Select options |
| `value` | string | `null` | Any string | Selected value |
| `name` | string | `null` | Any string | Select name |
| `id` | string | `null` | Any string | Select ID |

### Examples

```blade
<!-- Basic Select -->
<x-select 
    label="Country" 
    placeholder="Select your country"
    :options="[
        'us' => 'United States',
        'ca' => 'Canada',
        'uk' => 'United Kingdom'
    ]"
/>

<!-- With Default Value -->
<x-select 
    label="Status" 
    :options="['active' => 'Active', 'inactive' => 'Inactive']"
    value="active"
/>

<!-- Multiple Selection -->
<x-select 
    label="Skills" 
    multiple
    :options="[
        'php' => 'PHP',
        'js' => 'JavaScript',
        'python' => 'Python'
    ]"
/>

<!-- With Validation -->
<x-select 
    label="Category" 
    error="Please select a category"
    :options="$categories"
/>

<!-- Custom Options in Slot -->
<x-select label="Priority">
    <option value="low">🟢 Low</option>
    <option value="medium">🟡 Medium</option>
    <option value="high">🔴 High</option>
</x-select>
```

---

## Textarea Component

Multi-line text input with character counter support.

### Basic Usage

```blade
<x-textarea label="Message" placeholder="Enter your message" />
```

### Props

| Prop | Type | Default | Options | Description |
|------|------|---------|---------|-------------|
| `label` | string | `null` | Any string | Field label |
| `placeholder` | string | `null` | Any string | Placeholder text |
| `hint` | string | `null` | Any string | Help text |
| `error` | string | `null` | Any string | Error message |
| `required` | boolean | `false` | `true`, `false` | Required field |
| `disabled` | boolean | `false` | `true`, `false` | Disabled state |
| `readonly` | boolean | `false` | `true`, `false` | Readonly state |
| `rows` | integer | `3` | Any number | Number of rows |
| `maxlength` | integer | `null` | Any number | Maximum characters |
| `showCounter` | boolean | `false` | `true`, `false` | Show character counter |
| `value` | string | `null` | Any string | Default value |
| `name` | string | `null` | Any string | Textarea name |
| `id` | string | `null` | Any string | Textarea ID |

### Examples

```blade
<!-- Basic Textarea -->
<x-textarea label="Description" placeholder="Enter description" />

<!-- With Character Counter -->
<x-textarea 
    label="Bio" 
    placeholder="Tell us about yourself" 
    maxlength="500" 
    showCounter 
/>

<!-- Different Sizes -->
<x-textarea label="Short Note" rows="2" />
<x-textarea label="Long Content" rows="8" />

<!-- With Validation -->
<x-textarea 
    label="Feedback" 
    error="Feedback is required" 
    hint="Please provide detailed feedback"
/>

<!-- With Default Content -->
<x-textarea label="Template" value="Default template content..." />
```

---

## Badge Component

Status badges with automatic text contrast and multiple sizes.

### Basic Usage

```blade
<x-badge>Default</x-badge>
<x-badge variant="success">Success</x-badge>
```

### Props

| Prop | Type | Default | Options | Description |
|------|------|---------|---------|-------------|
| `variant` | string | `primary` | `primary`, `secondary`, `success`, `warning`, `danger`, `info`, `dark`, `light` | Color variant |
| `outline` | boolean | `false` | `true`, `false` | Outline style |
| `pill` | boolean | `false` | `true`, `false` | Rounded pill shape |
| `size` | string | `` | `xs`, `sm`, `md`, `lg` | Badge size |

### Examples

```blade
<!-- Color Variants -->
<x-badge variant="primary">Primary</x-badge>
<x-badge variant="secondary">Secondary</x-badge>
<x-badge variant="success">Success</x-badge>
<x-badge variant="warning">Warning</x-badge>
<x-badge variant="danger">Danger</x-badge>
<x-badge variant="info">Info</x-badge>

<!-- Sizes -->
<x-badge size="xs">Extra Small</x-badge>
<x-badge size="sm">Small</x-badge>
<x-badge size="md">Medium</x-badge>
<x-badge size="lg">Large</x-badge>

<!-- Styles -->
<x-badge outline>Outline</x-badge>
<x-badge pill>Pill Shape</x-badge>
<x-badge variant="success" pill>Success Pill</x-badge>

<!-- Status Examples -->
<x-badge variant="success">Active</x-badge>
<x-badge variant="warning">Pending</x-badge>
<x-badge variant="danger">Inactive</x-badge>

<!-- Count Examples -->
<x-badge variant="primary" pill>12</x-badge>
<x-badge variant="danger" size="sm">99+</x-badge>
```

---

## Alert Component

Notification alerts with icons and dismissible options.

### Basic Usage

```blade
<x-alert type="success" title="Success!">
    Operation completed successfully.
</x-alert>
```

### Props

| Prop | Type | Default | Options | Description |
|------|------|---------|---------|-------------|
| `type` | string | `info` | `success`, `info`, `warning`, `danger` | Alert type |
| `title` | string | `null` | Any string | Alert title |
| `dismissible` | boolean | `false` | `true`, `false` | Can be dismissed |
| `icon` | string | `null` | Icon name | Custom icon (overrides default) |
| `important` | boolean | `false` | `true`, `false` | Important styling |

### Examples

```blade
<!-- Basic Alerts -->
<x-alert type="success" title="Success!">
    Your changes have been saved successfully.
</x-alert>

<x-alert type="info" title="Information">
    Please check your email for verification instructions.
</x-alert>

<x-alert type="warning" title="Warning">
    Your session will expire in 5 minutes.
</x-alert>

<x-alert type="danger" title="Error">
    Something went wrong. Please try again.
</x-alert>

<!-- Dismissible Alert -->
<x-alert type="info" title="Notice" dismissible>
    This alert can be closed by clicking the X button.
</x-alert>

<!-- Without Title -->
<x-alert type="success">
    Simple success message without title.
</x-alert>

<!-- Important Alert -->
<x-alert type="danger" title="Critical Error" important>
    This is an important system alert.
</x-alert>

<!-- Custom Icon -->
<x-alert type="info" title="Custom" icon="star">
    Alert with custom star icon.
</x-alert>
```

---

## Card Component

Flexible card container with headers, footers, and status indicators.

### Basic Usage

```blade
<x-card title="Card Title">
    Card content goes here.
</x-card>
```

### Props

| Prop | Type | Default | Options | Description |
|------|------|---------|---------|-------------|
| `title` | string | `null` | Any string | Card title |
| `subtitle` | string | `null` | Any string | Card subtitle |
| `header` | slot | `null` | Blade content | Custom header content |
| `footer` | slot | `null` | Blade content | Custom footer content |
| `actions` | slot | `null` | Blade content | Header actions |
| `status` | string | `null` | `top`, `start`, `end`, `bottom` | Status indicator position |
| `statusColor` | string | `primary` | Color variants | Status indicator color |
| `ribbon` | string | `null` | Any string | Ribbon text |
| `ribbonColor` | string | `primary` | Color variants | Ribbon color |
| `ribbonPosition` | string | `top` | `top`, `bottom` | Ribbon position |
| `stacked` | boolean | `false` | `true`, `false` | Stacked appearance |
| `active` | boolean | `false` | `true`, `false` | Active state |

### Examples

```blade
<!-- Basic Card -->
<x-card title="Simple Card">
    This is a simple card with just a title and content.
</x-card>

<!-- Card with Subtitle -->
<x-card title="User Profile" subtitle="Manage your account settings">
    Profile content here.
</x-card>

<!-- Card with Actions -->
<x-card title="Settings">
    <x-slot:actions>
        <x-button size="sm">Edit</x-button>
    </x-slot:actions>
    
    Settings content here.
</x-card>

<!-- Card with Footer -->
<x-card title="Article">
    Article content goes here.
    
    <x-slot:footer>
        <x-button variant="primary">Read More</x-button>
    </x-slot:footer>
</x-card>

<!-- Card with Status Indicator -->
<x-card title="Server Status" status="top" statusColor="success">
    All systems operational.
</x-card>

<!-- Card with Ribbon -->
<x-card title="Premium Feature" ribbon="New" ribbonColor="primary">
    This is a new premium feature.
</x-card>

<!-- Custom Header -->
<x-card>
    <x-slot:header>
        <div class="d-flex justify-content-between align-items-center">
            <h3>Custom Header</h3>
            <x-badge variant="success">Online</x-badge>
        </div>
    </x-slot:header>
    
    Content with custom header.
</x-card>
```

---

## Table Component

Responsive table with styling options.

### Basic Usage

```blade
<x-table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>John Doe</td>
            <td>john@example.com</td>
        </tr>
    </tbody>
</x-table>
```

### Props

| Prop | Type | Default | Options | Description |
|------|------|---------|---------|-------------|
| `striped` | boolean | `false` | `true`, `false` | Striped rows |
| `hover` | boolean | `false` | `true`, `false` | Hover effect |
| `responsive` | boolean | `true` | `true`, `false` | Responsive wrapper |
| `small` | boolean | `false` | `true`, `false` | Compact size |
| `borderless` | boolean | `false` | `true`, `false` | No borders |

### Examples

```blade
<!-- Basic Table -->
<x-table striped hover>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>John Doe</td>
            <td><x-badge variant="success">Active</x-badge></td>
            <td>
                <x-button size="sm">Edit</x-button>
            </td>
        </tr>
    </tbody>
</x-table>

<!-- Compact Table -->
<x-table small borderless>
    <thead>
        <tr>
            <th>Item</th>
            <th>Price</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Product A</td>
            <td>$19.99</td>
        </tr>
    </tbody>
</x-table>
```

---

## Modal Component

Modal dialogs with different sizes and configurations.

### Basic Usage

```blade
<x-modal id="example-modal" title="Modal Title">
    Modal content goes here.
</x-modal>
```

### Props

| Prop | Type | Default | Options | Description |
|------|------|---------|---------|-------------|
| `id` | string | `null` | Any string | Modal ID |
| `title` | string | `null` | Any string | Modal title |
| `size` | string | `` | `xs`, `sm`, `md`, `lg`, `xl`, `fullscreen` | Modal size |
| `position` | string | `center` | `center`, `left`, `right`, `top`, `bottom` | Modal position |
| `centered` | boolean | `false` | `true`, `false` | Vertically centered |
| `scrollable` | boolean | `false` | `true`, `false` | Scrollable content |
| `backdrop` | string | `true` | `true`, `false`, `static` | Backdrop behavior |
| `keyboard` | string | `true` | `true`, `false` | Keyboard ESC |
| `focus` | string | `true` | `true`, `false` | Auto focus |
| `show` | boolean | `false` | `true`, `false` | Show by default |
| `type` | string | `null` | `danger`, `success`, `warning`, `info` | Modal type for styling |
| `icon` | string | `null` | Icon name | Header icon |
| `closable` | boolean | `true` | `true`, `false` | Show close button |
| `animation` | boolean | `true` | `true`, `false` | Enable fade animation |
| `blurIntensity` | string | `medium` | `light`, `medium`, `strong` | Backdrop blur intensity |
| `persistent` | boolean | `false` | `true`, `false` | Prevent closing via backdrop/ESC |
| `footer` | slot | `null` | Blade content | Modal footer |

### Examples

```blade
<!-- Basic Modal -->
<x-modal id="basic-modal" title="Confirmation">
    Are you sure you want to delete this item?
    
    <x-slot:footer>
        <x-button variant="secondary" data-bs-dismiss="modal">Cancel</x-button>
        <x-button variant="danger">Delete</x-button>
    </x-slot:footer>
</x-modal>

<!-- Large Modal -->
<x-modal id="large-modal" title="Settings" size="lg" centered>
    Large modal content with more space.
</x-modal>

<!-- Scrollable Modal -->
<x-modal id="scroll-modal" title="Long Content" scrollable>
    Very long content that will scroll...
</x-modal>

<!-- Modal with Icon and Type -->
<x-modal id="danger-modal" title="Delete Item" icon="alert-triangle" type="danger" size="sm">
    Are you sure you want to delete this item?
    
    <x-slot:footer>
        <x-button variant="secondary" data-bs-dismiss="modal">Cancel</x-button>
        <x-button variant="danger">Delete</x-button>
    </x-slot:footer>
</x-modal>

<!-- Positioned Modals -->
<x-modal id="left-modal" title="Left Modal" position="left">
    This modal slides in from the left.
</x-modal>

<x-modal id="right-modal" title="Right Modal" position="right">
    This modal slides in from the right.
</x-modal>

<!-- Size Variations -->
<x-modal id="xs-modal" title="Extra Small" size="xs">
    Compact modal for quick actions.
</x-modal>

<x-modal id="xl-modal" title="Extra Large" size="xl">
    Large modal with plenty of space for complex content.
</x-modal>

<!-- Blur Intensity -->
<x-modal id="blur-modal" title="Strong Blur" blurIntensity="strong">
    Heavy backdrop blur effect.
</x-modal>

<!-- Persistent Modal -->
<x-modal id="persistent-modal" title="Important Notice" persistent>
    This modal cannot be closed by clicking outside or pressing ESC.
    
    <x-slot:footer>
        <x-button variant="primary" data-bs-dismiss="modal">Close</x-button>
    </x-slot:footer>
</x-modal>

<!-- Programmatic Control -->
<script>
// Close persistent modal programmatically
function closeModal() {
    const modal = bootstrap.Modal.getInstance(document.getElementById('persistent-modal'));
    modal.hide();
}
</script>

<!-- Trigger Button -->
<x-button data-bs-toggle="modal" data-bs-target="#basic-modal">
    Open Modal
</x-button>
```

---

## Toast Component

Notification toasts for user feedback with auto-dismiss functionality.

### Basic Usage

```blade
<x-toast title="Success" type="success">
    Operation completed successfully!
</x-toast>
```

### Props

| Prop | Type | Default | Options | Description |
|------|------|---------|---------|-------------|
| `id` | string | `null` | Any string | Toast ID |
| `title` | string | `null` | Any string | Toast title |
| `avatar` | string | `null` | Image URL | User avatar |
| `timestamp` | string | `null` | Any string | Timestamp text |
| `autohide` | boolean | `true` | `true`, `false` | Auto dismiss |
| `delay` | integer | `5000` | Milliseconds | Auto dismiss delay |
| `show` | boolean | `false` | `true`, `false` | Show immediately |
| `translucent` | boolean | `false` | `true`, `false` | Translucent effect |
| `dismissible` | boolean | `true` | `true`, `false` | Show close button |
| `type` | string | `null` | `success`, `warning`, `danger`, `info` | Toast type |

### Examples

```blade
<!-- Basic Toast -->
<x-toast title="Notification" timestamp="just now">
    This is a basic toast notification.
</x-toast>

<!-- Success Toast -->
<x-toast title="Success!" type="success" timestamp="now">
    Your changes have been saved successfully.
</x-toast>

<!-- Warning Toast -->
<x-toast title="Warning" type="warning" timestamp="2 mins ago">
    Please check your input data.
</x-toast>

<!-- Error Toast -->
<x-toast title="Error" type="danger" timestamp="now">
    Something went wrong. Please try again.
</x-toast>

<!-- Toast with Avatar -->
<x-toast 
    title="John Doe" 
    avatar="/path/to/avatar.jpg" 
    timestamp="5 mins ago"
>
    Sent you a message.
</x-toast>

<!-- Translucent Toast -->
<x-toast title="Info" translucent>
    This toast has a translucent background.
</x-toast>

<!-- Non-dismissible Toast -->
<x-toast title="Important" dismissible="false" autohide="false">
    This toast cannot be dismissed and won't auto-hide.
</x-toast>

<!-- JavaScript Usage -->
<script>
// Show toast programmatically
const toast = new bootstrap.Toast(document.getElementById('my-toast'));
toast.show();
</script>
```

---

## Toast Container Component

Container for positioning and managing multiple toast notifications.

### Basic Usage

```blade
<x-toast-container>
    <x-toast title="First">First notification</x-toast>
    <x-toast title="Second">Second notification</x-toast>
</x-toast-container>
```

### Props

| Prop | Type | Default | Options | Description |
|------|------|---------|---------|-------------|
| `position` | string | `top-end` | `top-start`, `top-center`, `top-end`, `middle-start`, `middle-center`, `middle-end`, `bottom-start`, `bottom-center`, `bottom-end` | Container position |
| `spacing` | integer | `3` | Any number | Padding around container |

### Examples

```blade
<!-- Top Right (Default) -->
<x-toast-container position="top-end">
    <x-toast title="Success">Operation completed!</x-toast>
</x-toast-container>

<!-- Bottom Left -->
<x-toast-container position="bottom-start">
    <x-toast title="Info">New message received</x-toast>
</x-toast-container>

<!-- Center -->
<x-toast-container position="middle-center">
    <x-toast title="Warning">Important notice</x-toast>
</x-toast-container>

<!-- Custom Spacing -->
<x-toast-container position="top-end" spacing="5">
    <x-toast title="Custom">More padding around container</x-toast>
</x-toast-container>

<!-- Dynamic Toast Management -->
<x-toast-container position="top-end" id="toast-container">
    <!-- Toasts added dynamically via JavaScript -->
</x-toast-container>

<script>
function showToast(message, type = 'info') {
    const container = document.getElementById('toast-container');
    const toastHtml = `
        <div class="toast show" role="alert">
            <div class="toast-header">
                <strong class="me-auto">${type.charAt(0).toUpperCase() + type.slice(1)}</strong>
                <small>now</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">${message}</div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', toastHtml);
}
</script>
```

---

## Icon Component

SVG icon component using Tabler Icons.

### Basic Usage

```blade
<x-icon name="home" />
<x-icon name="user" size="32" />
```

### Props

| Prop | Type | Default | Options | Description |
|------|------|---------|---------|-------------|
| `name` | string | `home` | Icon name | Tabler icon name |
| `size` | integer | `24` | Any number | Icon size in pixels |
| `stroke` | integer | `2` | Any number | Stroke width |
| `color` | string | `currentColor` | CSS color | Icon color |

### Examples

```blade
<!-- Basic Icons -->
<x-icon name="home" />
<x-icon name="user" />
<x-icon name="mail" />
<x-icon name="settings" />

<!-- Different Sizes -->
<x-icon name="star" size="16" />
<x-icon name="star" size="24" />
<x-icon name="star" size="32" />
<x-icon name="star" size="48" />

<!-- Custom Colors -->
<x-icon name="heart" color="red" />
<x-icon name="check" color="green" />
<x-icon name="alert-triangle" color="orange" />

<!-- In Buttons -->
<x-button>
    <x-icon name="plus" /> Add Item
</x-button>
```

---

## Best Practices

### 1. Consistent Styling
- Use the same variant names across components
- Stick to the Tabler color palette
- Maintain consistent sizing scales

### 2. Accessibility
- Always provide labels for form inputs
- Use semantic HTML elements
- Include proper ARIA attributes

### 3. Validation
- Show clear error messages
- Use appropriate input types
- Provide helpful hints

### 4. Performance
- Use icons sparingly
- Optimize for mobile devices
- Consider loading states for async operations

### 5. Maintainability
- Keep components focused and single-purpose
- Use consistent prop naming
- Document component changes

---

## Integration with Livewire

These components work seamlessly with Livewire:

```blade
<!-- Livewire Component -->
<div>
    <x-input 
        label="Search" 
        wire:model.live="search" 
        placeholder="Type to search..." 
    />
    
    <x-button wire:click="save" loading="{{ $saving }}">
        Save Changes
    </x-button>
    
    @if($message)
        <x-alert type="success" title="Success!">
            {{ $message }}
        </x-alert>
    @endif
</div>
```

This documentation covers all the reusable components and their usage patterns. Each component is designed to be flexible, accessible, and consistent with Tabler's design system.
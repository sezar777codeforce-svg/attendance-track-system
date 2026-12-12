<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Department;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;

class UserController extends Controller
{
    // تعريف ثوابت الأدوار لتسهيل الصيانة
    private $superAdminRole = 'مدير النظام';

    private $managerRoles = [
        'مدير المستخدمين',
        'مدير المواد',
        'مدير الطلاب',
        'مدير المحاضرات',
        'مدير الامتحانات',
    ];

    private $employeeRoles = [
        'موظف المستخدمين',
        'موظف المواد',
        'موظف الطلاب',
        'موظف المحاضرات',
        'موظف الامتحانات',
    ];

    /**
     * 1. عرض قائمة المستخدمين مع البحث والفلترة
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->get();
        $title = 'قائمة المستخدمين';

        return view('users.index', compact('users', 'title'));
    }

    /**
     * 2. عرض نموذج الإضافة
     */
    public function create()
    {
        $title = 'إضافة مستخدم جديد';
        $currentRole = session('role');
        $allowedRoles = [];

        if ($currentRole === $this->superAdminRole) {
            $existingManagers = User::whereIn('role', $this->managerRoles)
                ->pluck('role')
                ->toArray();

            $availableManagers = array_diff(
                $this->managerRoles,
                $existingManagers
            );

            $allowedRoles = array_merge(
                array_values($availableManagers),
                $this->employeeRoles,
                ['مدرس', 'طالب']
            );
        } elseif ($currentRole === 'مدير المستخدمين') {
            $allowedRoles = array_merge(
                $this->employeeRoles,
                ['مدرس', 'طالب']
            );
        } elseif ($currentRole === 'موظف المستخدمين') {
            $allowedRoles = ['مدرس', 'طالب'];
        }

        $departments = Department::orderBy('department_name')->get();

        return view('users.create', compact(
            'title',
            'allowedRoles',
            'departments'
        ));
    }

    /**
     * 3. حفظ مستخدم جديد
     */
    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();

        $currentRole = session('role');
        $requestedRole = $validated['role'];

        // التحقق من الصلاحيات ومنع إنشاء أدوار غير مسموحة
        if ($currentRole === $this->superAdminRole) {
            if ($requestedRole === $this->superAdminRole) {
                return back()
                    ->withInput()
                    ->with('error', 'لا يمكن إنشاء أكثر من مدير نظام واحد في النظام.');
            }

            if (
                in_array($requestedRole, $this->managerRoles, true) &&
                User::where('role', $requestedRole)->exists()
            ) {
                return back()
                    ->withInput()
                    ->with('error', 'يوجد بالفعل مدير لهذا القسم. يجب حذف المدير الحالي أولاً.');
            }
        } elseif ($currentRole === 'مدير المستخدمين') {
            if (
                in_array($requestedRole, $this->managerRoles, true) ||
                $requestedRole === $this->superAdminRole
            ) {
                return back()
                    ->withInput()
                    ->with('error', 'غير مصرح لك بإنشاء حسابات المدراء. تواصل مع مدير النظام.');
            }
        } elseif ($currentRole === 'موظف المستخدمين') {
            if (!in_array($requestedRole, ['مدرس', 'طالب'], true)) {
                return back()
                    ->withInput()
                    ->with('error', 'غير مصرح لك بإنشاء هذا النوع من الحسابات. يمكنك فقط إضافة مدرسين وطلاب.');
            }
        }

        // الطالب يأخذ قسمه من سجل Student، ومدير النظام لا يحتاج قسماً أكاديمياً.
        if (in_array($requestedRole, ['طالب', $this->superAdminRole], true)) {
            $validated['department_id'] = null;
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('users', 'public');
        }

        User::create($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'تم إضافة المستخدم بنجاح');
    }

    /**
     * 4. عرض التفاصيل
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        $title = 'تفاصيل المستخدم';

        return view('users.show', compact('user', 'title'));
    }

    /**
     * 5. عرض نموذج التعديل
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);

        $title = 'تعديل بيانات المستخدم';
        $currentRole = session('role');
        $allowedRoles = [];

        // التحقق من صلاحية تعديل هذا المستخدم
        if ($currentRole === $this->superAdminRole) {
            if ($user->id == session('user_id')) {
                $allowedRoles = [$this->superAdminRole];
            } else {
                $existingManagers = User::whereIn('role', $this->managerRoles)
                    ->where('id', '!=', $user->id)
                    ->pluck('role')
                    ->toArray();

                $availableManagers = array_diff(
                    $this->managerRoles,
                    $existingManagers
                );

                $allowedRoles = array_merge(
                    array_values($availableManagers),
                    $this->employeeRoles,
                    ['مدرس', 'طالب']
                );
            }
        } elseif ($currentRole === 'مدير المستخدمين') {
            if (
                in_array($user->role, $this->managerRoles, true) ||
                $user->role === $this->superAdminRole
            ) {
                return redirect()
                    ->route('users.index')
                    ->with('error', 'غير مصرح لك بتعديل حسابات المدراء.');
            }

            $allowedRoles = array_merge(
                $this->employeeRoles,
                ['مدرس', 'طالب']
            );
        } elseif ($currentRole === 'موظف المستخدمين') {
            if (!in_array($user->role, ['مدرس', 'طالب'], true)) {
                return redirect()
                    ->route('users.index')
                    ->with('error', 'غير مصرح لك بتعديل هذا الحساب.');
            }

            $allowedRoles = ['مدرس', 'طالب'];
        }

        $departments = Department::orderBy('department_name')->get();

        return view('users.edit', compact(
            'user',
            'title',
            'allowedRoles',
            'departments'
        ));
    }

    /**
     * 6. تحديث البيانات
     */
    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validated();

        $currentRole = session('role');
        $requestedRole = $validated['role'];

        // التحقق من الصلاحيات عند التحديث
        if ($currentRole === 'مدير المستخدمين') {
            if (
                in_array($user->role, $this->managerRoles, true) ||
                $user->role === $this->superAdminRole
            ) {
                return back()
                    ->with('error', 'غير مصرح لك بتعديل حسابات المدراء.');
            }

            if (
                in_array($requestedRole, $this->managerRoles, true) ||
                $requestedRole === $this->superAdminRole
            ) {
                return back()
                    ->with('error', 'غير مصرح لك بتعيين هذا الدور.');
            }
        } elseif ($currentRole === 'موظف المستخدمين') {
            if (
                !in_array($user->role, ['مدرس', 'طالب'], true) ||
                !in_array($requestedRole, ['مدرس', 'طالب'], true)
            ) {
                return back()
                    ->with('error', 'غير مصرح لك بتعديل هذا الحساب.');
            }
        }

        // الطالب يأخذ قسمه من سجل Student، ومدير النظام لا يحتاج قسماً أكاديمياً.
        if (in_array($requestedRole, ['طالب', $this->superAdminRole], true)) {
            $validated['department_id'] = null;
        }

        if ($request->hasFile('image')) {
            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }

            $validated['image'] = $request->file('image')->store('users', 'public');
        }

        $user->update($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'تم تحديث بيانات المستخدم بنجاح');
    }

    /**
     * 7. حذف المستخدم
     */
    public function destroy($id)
    {
        // منع حذف حساب النفس
        if (session('user_id') == $id) {
            return redirect()
                ->back()
                ->with('error', 'لا يمكنك حذف حسابك الشخصي!');
        }

        $user = User::findOrFail($id);

        // منع حذف مدير النظام
        if ($user->role === $this->superAdminRole) {
            return redirect()
                ->back()
                ->with('error', 'لا يمكن حذف حساب مدير النظام.');
        }

        // منع مدير المستخدمين من حذف مدراء آخرين
        if (
            session('role') === 'مدير المستخدمين' &&
            in_array($user->role, $this->managerRoles, true)
        ) {
            return redirect()
                ->back()
                ->with('error', 'غير مصرح لك بحذف حسابات المدراء.');
        }

        if ($user->image && Storage::disk('public')->exists($user->image)) {
            Storage::disk('public')->delete($user->image);
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'تم حذف المستخدم بنجاح');
    }

    /**
     * 8. تغيير حالة المستخدم
     */
    public function toggleStatus($id)
    {
        // منع تعطيل حساب النفس
        if (session('user_id') == $id) {
            return redirect()
                ->back()
                ->with('error', 'لا يمكنك تعطيل حسابك الشخصي!');
        }

        $user = User::findOrFail($id);

        // منع تعطيل مدير النظام
        if ($user->role === $this->superAdminRole) {
            return redirect()
                ->back()
                ->with('error', 'لا يمكن تعطيل حساب مدير النظام.');
        }

        // منع مدير المستخدمين من تعطيل مدراء آخرين
        if (
            session('role') === 'مدير المستخدمين' &&
            in_array($user->role, $this->managerRoles, true)
        ) {
            return redirect()
                ->back()
                ->with('error', 'غير مصرح لك بتغيير حالة حسابات المدراء.');
        }

        $user->status = ($user->status == 'نشط') ? 'معطل' : 'نشط';
        $user->save();

        return redirect()
            ->back()
            ->with('success', 'تم تغيير حالة المستخدم بنجاح');
    }
}
<div class="table-responsive">
    <table class="table table-hover table-striped mb-0 text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>نوع الامتحان</th>
                <th>المادة</th>
                <th>الشعبة</th>
                <th>التاريخ / الوقت</th>
                <th>القاعة</th>
                <th>الدرجة العظمى</th>
                <th>الطلاب المرصودين</th>
                <th>العمليات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($exams as $exam)
                <tr>
                    <td><span class="badge bg-info text-dark">{{ $exam->examType->type_name }}</span></td>
                    <td class="fw-bold">{{ $exam->course->course_name }}</td>
                    <td>{{ $exam->section->section_name }}</td>
                    <td>{{ $exam->exam_date->format('Y-m-d') }} <br> <small class="text-muted">{{ substr($exam->exam_time, 0, 5) }}</small></td>
                    <td><span class="badge bg-secondary">{{ $exam->room }}</span></td>
                    <td><span class="badge bg-primary">{{ $exam->max_grade }}</span></td>
                    <td><span class="badge bg-success">{{ $exam->grades_count }} طالب</span></td>
                    <td>
                        <div class="d-flex justify-content-center gap-1">
                            {{-- العرض: للجميع --}}
                            <a href="{{ route('exams.show', $exam) }}" class="btn btn-sm btn-outline-info" title="عرض التفاصيل"><i class="bi bi-eye"></i></a>

                            {{-- رصد الدرجات (تعديل) + التعديل: لمدير/موظف الامتحانات + شؤون الامتحانات + مدير النظام --}}
                            @if(in_array(session('role'), ['مدير النظام', 'مدير الامتحانات', 'موظف الامتحانات', 'شؤون الامتحانات']))
                                <a href="{{ route('grades.index', $exam) }}" class="btn btn-sm btn-outline-primary" title="رصد الدرجات"><i class="bi bi-pencil-square"></i></a>
                                <a href="{{ route('exams.edit', $exam) }}" class="btn btn-sm btn-outline-warning" title="تعديل"><i class="bi bi-pencil"></i></a>
                            @endif

                            {{-- رصد الدرجات (قراءة فقط): للمدرس --}}
                            @if(session('role') === 'مدرس')
                                <a href="{{ route('grades.index', $exam) }}" class="btn btn-sm btn-outline-success" title="رصد الدرجات"><i class="bi bi-pencil-square"></i></a>
                            @endif

                            {{-- الحذف: لمدير الامتحانات + مدير النظام فقط --}}
                            @if(in_array(session('role'), ['مدير النظام', 'مدير الامتحانات']))
                                <form action="{{ route('exams.destroy', $exam) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا الامتحان؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-muted py-5">لا توجد امتحانات تطابق بحثك.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
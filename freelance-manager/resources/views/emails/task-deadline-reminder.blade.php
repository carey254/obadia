<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Deadline Reminder</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
            margin: -30px -30px 30px -30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: 600;
        }
        .alert-24h {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            color: #856404;
        }
        .alert-5h {
            background: #f8d7da;
            border-left: 4px solid #dc3545;
            color: #721c24;
        }
        .task-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .task-details h3 {
            margin-top: 0;
            color: #667eea;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #666;
        }
        .detail-value {
            color: #333;
        }
        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: 600;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⏰ Task Deadline Reminder</h1>
        </div>

        <div class="alert {{ $hoursRemaining === 24 ? 'alert-24h' : 'alert-5h' }}">
            @if($hoursRemaining === 24)
                ⚠️ <strong>24 Hours Remaining!</strong> Your task deadline is approaching.
            @else
                🚨 <strong>5 Hours Remaining!</strong> Your task deadline is very soon!
            @endif
        </div>

        <p>Hello {{ $task->user->name }},</p>

        <p>This is a reminder that you have a task with a deadline approaching:</p>

        <div class="task-details">
            <h3>Task Details</h3>
            <div class="detail-row">
                <span class="detail-label">Task Description:</span>
                <span class="detail-value">{{ $task->task_description }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Employer:</span>
                <span class="detail-value">{{ $task->employer }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Pages:</span>
                <span class="detail-value">{{ number_format($task->pages) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Amount:</span>
                <span class="detail-value">{{ number_format($task->amount, 2) }} KSH</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Current Status:</span>
                <span class="detail-value">
                    @if($task->status === 'pending')
                        <strong style="color: #4299e1;">Pending (In Progress)</strong>
                    @elseif($task->status === 'unpaid')
                        <strong style="color: #ed8936;">Unpaid (Submitted)</strong>
                    @else
                        <strong style="color: #48bb78;">Paid</strong>
                    @endif
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Deadline:</span>
                <span class="detail-value"><strong>{{ $task->deadline->format('F d, Y \a\t g:i A') }}</strong></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Time Remaining:</span>
                <span class="detail-value"><strong style="color: #dc3545;">{{ $hoursRemaining }} hours</strong></span>
            </div>
        </div>

        @if($task->status === 'pending')
            <p><strong>⚠️ Important:</strong> Your task is still marked as "Pending" (In Progress). Please make sure to submit your work before the deadline!</p>
        @endif

        <div style="text-align: center;">
            <a href="{{ route('tasks.edit', $task) }}" class="cta-button">View & Update Task</a>
        </div>

        <p>Best regards,<br><strong>OBADIA Task Management System</strong></p>

        <div class="footer">
            <p>This is an automated reminder. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} OBADIA. All rights reserved.</p>
        </div>
    </div>
</body>
</html>


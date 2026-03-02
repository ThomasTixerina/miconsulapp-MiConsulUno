"""
Sistema de logging para workflows.
Registra ejecuciones en archivo JSON para visualización en panel de MiConsul.
"""

import json
import logging
from datetime import datetime
from pathlib import Path
from typing import Optional, Dict, Any, List
from dataclasses import dataclass, asdict
import threading
import os

from .config import get_config


@dataclass
class LogEntry:
    timestamp: str
    workflow: str
    status: str  # 'success', 'error', 'warning', 'info'
    message: str
    params: Dict[str, Any] = None
    result: Dict[str, Any] = None
    error: str = None
    duration_ms: int = None
    
    def to_dict(self) -> Dict:
        return {k: v for k, v in asdict(self).items() if v is not None}


class WorkflowLogger:
    def __init__(self, log_file: str = None):
        self.config = get_config()
        self.log_file = Path(log_file or self.config.LOG_FILE)
        self._lock = threading.Lock()
        self._ensure_log_file()
        
        self._setup_python_logger()
    
    def _setup_python_logger(self):
        self.logger = logging.getLogger('miconsul.workflows')
        self.logger.setLevel(getattr(logging, self.config.LOG_LEVEL, logging.INFO))
        
        if not self.logger.handlers:
            console_handler = logging.StreamHandler()
            console_handler.setLevel(logging.INFO)
            formatter = logging.Formatter(
                '%(asctime)s - %(name)s - %(levelname)s - %(message)s'
            )
            console_handler.setFormatter(formatter)
            self.logger.addHandler(console_handler)
    
    def _ensure_log_file(self):
        self.log_file.parent.mkdir(parents=True, exist_ok=True)
        
        if not self.log_file.exists():
            self._write_logs([])
    
    def _read_logs(self) -> List[Dict]:
        try:
            with open(self.log_file, 'r', encoding='utf-8') as f:
                return json.load(f)
        except (json.JSONDecodeError, FileNotFoundError):
            return []
    
    def _write_logs(self, logs: List[Dict]):
        with self._lock:
            with open(self.log_file, 'w', encoding='utf-8') as f:
                json.dump(logs, f, indent=2, ensure_ascii=False, default=str)
    
    def log(
        self,
        workflow: str,
        status: str,
        message: str,
        params: Dict = None,
        result: Dict = None,
        error: str = None,
        duration_ms: int = None
    ) -> LogEntry:
        
        entry = LogEntry(
            timestamp=datetime.now().isoformat(),
            workflow=workflow,
            status=status,
            message=message,
            params=params,
            result=result,
            error=error,
            duration_ms=duration_ms
        )
        
        logs = self._read_logs()
        logs.insert(0, entry.to_dict())
        
        max_entries = 1000
        logs = logs[:max_entries]
        
        self._write_logs(logs)
        
        if status == 'error':
            self.logger.error(f"[{workflow}] {message} - {error}")
        elif status == 'warning':
            self.logger.warning(f"[{workflow}] {message}")
        else:
            self.logger.info(f"[{workflow}] {message}")
        
        return entry
    
    def log_success(self, workflow: str, message: str, params: Dict = None, result: Dict = None, duration_ms: int = None) -> LogEntry:
        return self.log(workflow, 'success', message, params=params, result=result, duration_ms=duration_ms)
    
    def log_error(self, workflow: str, message: str, error: str = None, params: Dict = None, duration_ms: int = None) -> LogEntry:
        return self.log(workflow, 'error', message, params=params, error=error, duration_ms=duration_ms)
    
    def log_warning(self, workflow: str, message: str, params: Dict = None) -> LogEntry:
        return self.log(workflow, 'warning', message, params=params)
    
    def log_info(self, workflow: str, message: str, params: Dict = None) -> LogEntry:
        return self.log(workflow, 'info', message, params=params)
    
    def get_recent_logs(self, limit: int = 100, workflow: str = None, status: str = None) -> List[Dict]:
        logs = self._read_logs()
        
        if workflow:
            logs = [l for l in logs if l.get('workflow') == workflow]
        if status:
            logs = [l for l in logs if l.get('status') == status]
        
        return logs[:limit]
    
    def get_stats(self, hours: int = 24) -> Dict:
        logs = self._read_logs()
        
        cutoff = datetime.now().timestamp() - (hours * 3600)
        
        recent_logs = [
            l for l in logs
            if datetime.fromisoformat(l['timestamp']).timestamp() > cutoff
        ]
        
        total = len(recent_logs)
        success = sum(1 for l in recent_logs if l.get('status') == 'success')
        error = sum(1 for l in recent_logs if l.get('status') == 'error')
        warning = sum(1 for l in recent_logs if l.get('status') == 'warning')
        
        workflows = {}
        for l in recent_logs:
            wf = l.get('workflow', 'unknown')
            workflows[wf] = workflows.get(wf, 0) + 1
        
        return {
            'total': total,
            'success': success,
            'error': error,
            'warning': warning,
            'success_rate': round(success / total * 100, 1) if total > 0 else 0,
            'workflows': workflows,
            'hours': hours
        }
    
    def clear_old_logs(self, days: int = 30):
        logs = self._read_logs()
        cutoff = datetime.now().timestamp() - (days * 24 * 3600)
        
        logs = [
            l for l in logs
            if datetime.fromisoformat(l['timestamp']).timestamp() > cutoff
        ]
        
        self._write_logs(logs)
        self.logger.info(f"Logs antiguos eliminados (>{days} días)")


_logger: Optional[WorkflowLogger] = None


def get_logger() -> WorkflowLogger:
    global _logger
    if _logger is None:
        _logger = WorkflowLogger()
    return _logger


def log_execution(workflow: str, status: str, message: str, **kwargs) -> LogEntry:
    return get_logger().log(workflow, status, message, **kwargs)


def log_success(workflow: str, message: str, **kwargs) -> LogEntry:
    return get_logger().log_success(workflow, message, **kwargs)


def log_error(workflow: str, message: str, **kwargs) -> LogEntry:
    return get_logger().log_error(workflow, message, **kwargs)


def log_warning(workflow: str, message: str, **kwargs) -> LogEntry:
    return get_logger().log_warning(workflow, message, **kwargs)


def log_info(workflow: str, message: str, **kwargs) -> LogEntry:
    return get_logger().log_info(workflow, message, **kwargs)

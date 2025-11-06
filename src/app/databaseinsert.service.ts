import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

@Injectable({
  providedIn: 'root'
})
export class DatabaseinsertService {

  // private apiUrl = 'http://localhost/habitro/admin/api/insert';
  private apiUrl = 'https://www.habitro.com/admin/api/insert';

  constructor(private http: HttpClient) { }
  submitFormData(data: any, table: string): Observable<any> {
    return this.http.post<any>(`${this.apiUrl}?table=${table}`, data);
  }

}

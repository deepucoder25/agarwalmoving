//blank line is required
app.controller('ctrl_reviews',function($scope,$http){
	$http.get('login/check_valid_session').success (function(data) {if(data!=1){window.location.assign('<?=site_url("login")?>');}});
	
	$http.get("reviews/view_data").success(function(data){
		$scope.datadb=data;
	})
	$scope.editForm={};
	$scope.editDate={value:null, time:''};
	$scope.update=function(rid,st){
		$http.get("reviews/save?id="+rid+"&status="+st).success(function(data){
			console.log(data);
			messages("success", "Success!","Review Updated Successfully", 3000);
		})
	}
	$scope.openEdit=function(r){
		$scope.editForm={
			r_id: r.r_id,
			name: r.unm,
			email: r.email,
			stars: String(r.rt),
			r_title: r.t,
			r_desc: r.cmt,
			r_type: r.ty,
			admin_reply: r.ar,
			status: String(r.st)
		};
		// date input needs a Date object; the original time is kept and added back on save
		var d=/^(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}:\d{2}:\d{2}))?/.exec(r.pd || r.tm || '');
		$scope.editDate={
			value: d ? new Date(+d[1], d[2]-1, +d[3]) : null,
			time: (d && d[4]) || '00:00:00'
		};
		$("#reviewEditModal").modal("show");
	}
	$scope.saveEdit=function(){
		var dt=$scope.editDate.value;
		if(!dt){
			alert("Please select a valid review date.");
			return;
		}
		var fd = new FormData();
		fd.append('posted_date', ('000'+dt.getFullYear()).slice(-4)+'-'+('0'+(dt.getMonth()+1)).slice(-2)+'-'+('0'+dt.getDate()).slice(-2)+' '+$scope.editDate.time);
		angular.forEach($scope.editForm, function(val, key){
			fd.append(key, (val === null || val === undefined) ? "" : val);
		});
		$http.post("reviews/update_data", fd, {
			transformRequest: angular.identity,
			headers: {'Content-Type': undefined}
		}).success(function(data){
			$("#reviewEditModal").modal("hide");
			$http.get("reviews/view_data").success(function(data){
				$scope.datadb=data;
			})
			messages("success", "Success!","Review Updated Successfully", 3000);
		})
	}
	$scope.deleteReview=function(rid){
		if(confirm("Delete this review? This cannot be undone.")){
			$http.get("reviews/delete_data?id="+rid).success(function(data){
				$http.get("reviews/view_data").success(function(data){
					$scope.datadb=data;
				})
				messages("success", "Success!","Review Deleted Successfully", 3000);
			})
		}
	}
	
});
